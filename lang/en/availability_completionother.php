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
 * English language pack for Activity completion in other course
 *
 * @package    availability_completionother
 * @category   string
 * @copyright  2025 Stefan Hanauska
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['description'] = 'Require student to complete an activity in another course';
$string['label_cm'] = 'Activity or resource';
$string['label_completion'] = 'Required completion status';
$string['missing'] = '(Missing activity)';
$string['option_complete'] = 'must be marked complete';
$string['option_fail'] = 'must be complete with fail grade';
$string['option_incomplete'] = 'must not be marked complete';
$string['option_pass'] = 'must be complete with pass grade';
$string['pluginname'] = 'Activity completion in other course';
$string['privacy:metadata'] = 'The Activity completion in other course plugin doesn\'t store any personal data.';
$string['requires_complete'] = 'The activity <strong>{$a->modulename}</strong> in the course <strong>{$a->coursename}</strong> is marked complete';
$string['requires_complete_fail'] = 'The activity <strong>{$a->modulename}</strong> in the course <strong>{$a->coursename}</strong> is complete and failed';
$string['requires_complete_pass'] = 'The activity <strong>{$a->modulename}</strong> in the course <strong>{$a->coursename}</strong> is complete and passed';
$string['requires_incomplete'] = 'The activity <strong>{$a->modulename}</strong> in the course <strong>{$a->coursename}</strong> is incomplete';
$string['requires_not_complete_fail'] = 'The activity <strong>{$a->modulename}</strong> in the course <strong>{$a->coursename}</strong> is not complete and failed';
$string['requires_not_complete_pass'] = 'The activity <strong>{$a->modulename}</strong> in the course <strong>{$a->coursename}</strong> is not complete and passed';
$string['title'] = 'Activity completion in other course';
