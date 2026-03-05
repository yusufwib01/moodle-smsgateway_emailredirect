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

/**
 * Language strings for smsgateway_emailredirect.
 *
 * @package    smsgateway_emailredirect
 * @copyright  2026 Yusuf Wibisono <yusuf.wibisono@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'SMS gateway email redirect';
$string['information'] = 'This gateway is for <strong>testing purposes only</strong>. Instead of sending a real SMS, it delivers the message to the recipient\'s Moodle email address. If no user is associated with the message, it falls back to the configured fallback email address.';
$string['subjectprefix'] = 'Email subject prefix';
$string['subjectprefix_help'] = 'Text prepended to the email subject line, e.g. "[SMS Test]".';
