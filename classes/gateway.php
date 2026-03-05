<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace smsgateway_emailredirect;

use core_sms\message;
use core_sms\message_status;

/**
 * Email-redirect SMS gateway.
 *
 * Instead of sending a real SMS this gateway delivers the message body to
 * the recipient's Moodle email address (or a configured fallback address).
 * Intended for development / testing of SMS MFA flows.
 *
 * @package    smsgateway_emailredirect
 * @copyright  2026 Yusuf Wibisono <yusuf.wibisono@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class gateway extends \core_sms\gateway {
    #[\Override]
    public function send(message $message): message {
        global $DB, $USER;

        $toemail = null;
        $touser  = null;

        $userfields = 'id, email, username, firstname, lastname, '
            . 'firstnamephonetic, lastnamephonetic, middlename, alternatename, '
            . 'maildisplay, mailformat, lang, deleted, suspended, auth, emailstop';

        if (!empty($message->recipientuserid)) {
            $touser = $DB->get_record('user', ['id' => $message->recipientuserid], $userfields);
            if ($touser && validate_email($touser->email)) {
                $toemail = $touser->email;
            }
        }

        if ($toemail === null && !empty($USER->id) && !isguestuser($USER)) {
            $touser = $DB->get_record('user', ['id' => $USER->id], $userfields);
            if ($touser && validate_email($touser->email)) {
                $toemail = $touser->email;
            }
        }

        if ($toemail === null) {
            $fallback = trim($this->config->fallbackemail ?? '');
            if ($fallback !== '' && validate_email($fallback)) {
                $touser = (object) [
                    'id' => -1,
                    'email' => $fallback,
                    'firstname' => 'SMS',
                    'lastname' => 'Recipient',
                    'username' => 'emailredirect_fallback',
                    'firstnamephonetic' => '',
                    'lastnamephonetic' => '',
                    'middlename' => '',
                    'alternatename' => '',
                    'maildisplay' => 0,
                    'mailformat' => 0,
                    'lang' => 'en',
                    'deleted' => 0,
                    'suspended' => 0,
                    'auth' => 'manual',
                    'emailstop' => 0,
                ];
                $toemail = $fallback;
            }
        }

        if ($toemail === null || $touser === null) {
            return $message->with(status: message_status::GATEWAY_FAILED);
        }

        $noreply = \core_user::get_noreply_user();

        $prefix  = trim($this->config->subjectprefix ?? '[SMS Test]');
        $subject = $prefix . ' SMS to ' . $message->recipientnumber;

        $body = $message->content ?? '(no content)';

        $result = email_to_user(
            user: $touser,
            from: $noreply,
            subject: $subject,
            messagetext: $body,
        );

        $status = $result ? message_status::GATEWAY_SENT : message_status::GATEWAY_FAILED;

        return $message->with(status: $status);
    }

    #[\Override]
    public function get_send_priority(message $message): int {
        return 50;
    }
}
