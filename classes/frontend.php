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

namespace availability_completionother;

/**
 * Activity completion in other course frontend
 *
 * @package    availability_completionother
 * @copyright  2025 Stefan Hanauska
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class frontend extends \core_availability\frontend {
    /**
     * Returns the JavaScript strings used in the frontend.
     *
     * @return array
     */
    protected function get_javascript_strings() {
        return ['option_complete', 'option_fail', 'option_incomplete', 'option_pass',
                        'label_cm', 'label_completion'];
    }

    /**
     * Returns the JavaScript initialization parameters.
     *
     * @param [type] $course
     * @param \cm_info|null $cm
     * @param \section_info|null $section
     * @return array
     */
    protected function get_javascript_init_params($course, ?\cm_info $cm = null, ?\section_info $section = null) {
    }

    /**
     * This method would need to check wheter in any course this person has access to is any activity with completion
     * tracking enabled. Too much work, just returning true.
     *
     * @param [type] $course
     * @param \cm_info|null $cm
     * @param \section_info|null $section
     * @return void
     */
    protected function allow_add($course, ?\cm_info $cm = null, ?\section_info $section = null) {
        return true;
    }
}
