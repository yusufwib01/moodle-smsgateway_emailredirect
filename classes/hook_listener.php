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

use core_sms\hook\after_sms_gateway_form_hook;

/**
 * Hook listener for smsgateway_emailredirect.
 *
 * @package    smsgateway_emailredirect
 * @copyright  2026 Yusuf Wibisono <yusuf.wibisono@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_listener {
    /**
     * Add plugin-specific fields to the SMS gateway setup form.
     *
     * @param after_sms_gateway_form_hook $hook
     */
    public static function set_form_definition(after_sms_gateway_form_hook $hook): void {
        if ($hook->plugin !== 'smsgateway_emailredirect') {
            return;
        }

        $mform = $hook->mform;

        $mform->addElement('static', 'emailredirect_information', '', get_string('information', 'smsgateway_emailredirect'));

        $mform->addElement(
            'text',
            'subjectprefix',
            get_string('subjectprefix', 'smsgateway_emailredirect'),
            'maxlength="100" size="30"',
        );
        $mform->setType('subjectprefix', PARAM_TEXT);
        $mform->addRule('subjectprefix', get_string('maximumchars', '', 100), 'maxlength', 100);
        $mform->addHelpButton('subjectprefix', 'subjectprefix', 'smsgateway_emailredirect');
        $mform->setDefault('subjectprefix', '[SMS Test]');
    }
}
