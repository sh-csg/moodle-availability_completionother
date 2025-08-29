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
 * Activity completion in other course condition
 *
 * Documentation: {@link https://moodledev.io/docs/apis/plugintypes/availability}
 *
 * @package    availability_completionother
 * @copyright  2025 Stefan Hanauska
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class condition extends \core_availability\condition {
    /** @var int unknown module cm value */
    public const CM_UNKNOWN = -1000;

    /** @var int ID of module that this depends on */
    protected $cmid;

    /** @var int Expected completion type (one of the COMPLETE_xx constants) */
    protected $expectedcompletion;

    /** @var int ID of the course that this module is in */
    protected $courseid;

    /**
     * Constructor.
     *
     * @param \stdClass $structure Data structure from JSON decode
     * @throws \coding_exception If invalid data structure.
     */
    public function __construct($structure) {
        // Get cmid.
        if (isset($structure->cm) && is_number($structure->cm)) {
            $this->cmid = (int)$structure->cm;
            $cm = get_coursemodule_from_id('', $this->cmid, 0, false, IGNORE_MISSING);
            if ($cm) {
                $this->courseid = $cm->course;
            } else {
                $this->cmid = self::CM_UNKNOWN;
            }
        } else {
            throw new \coding_exception('Missing or invalid ->cm for completion condition');
        }
        // Get expected completion.
        if (
            isset($structure->e) && in_array(
                $structure->e,
                [COMPLETION_COMPLETE, COMPLETION_INCOMPLETE,
                COMPLETION_COMPLETE_PASS,
                COMPLETION_COMPLETE_FAIL]
            )
        ) {
            $this->expectedcompletion = $structure->e;
        } else {
            throw new \coding_exception('Missing or invalid ->e for completion condition');
        }
    }

    /**
     * Determines whether a particular item is currently available
     * according to this availability condition.
     *
     * If implementations require a course or modinfo, they should use
     * the get methods in $info.
     *
     * The $not option is potentially confusing. This option always indicates
     * the 'real' value of NOT. For example, a condition inside a 'NOT AND'
     * group will get this called with $not = true, but if you put another
     * 'NOT OR' group inside the first group, then a condition inside that will
     * be called with $not = false. We need to use the real values, rather than
     * the more natural use of the current value at this point inside the tree,
     * so that the information displayed to users makes sense.
     *
     * @param bool $not Set true if we are inverting the condition
     * @param \core_availability\info $info Item we're checking
     * @param bool $grabthelot Performance hint: if true, caches information
     *   required for all course-modules, to make the front page and similar
     *   pages work more quickly (works only for current user)
     * @param int $userid User ID to check availability for
     * @return bool True if available
     */
    public function is_available($not, \core_availability\info $info, $grabthelot, $userid) {
        $modinfo = $info->get_modinfo();
        $completion = new \completion_info($modinfo->get_course());
        if (!array_key_exists($this->cmid, $modinfo->cms) || $modinfo->cms[$this->cmid]->deletioninprogress) {
            $allow = false;
        } else {
            $completiondata = $completion->get_data((object)['id' => $this->cmid], $grabthelot, $userid);
            $allow = true;
            if ($this->expectedcompletion == COMPLETION_COMPLETE) {
                // Complete also allows the pass state.
                switch ($completiondata->completionstate) {
                    case COMPLETION_COMPLETE:
                    case COMPLETION_COMPLETE_PASS:
                        break;
                    default:
                        $allow = false;
                }
            } else if ($this->expectedcompletion == COMPLETION_INCOMPLETE) {
                // Incomplete also allows the fail state.
                switch ($completiondata->completionstate) {
                    case COMPLETION_INCOMPLETE:
                    case COMPLETION_COMPLETE_FAIL:
                        break;
                    default:
                        $allow = false;
                }
            } else {
                // Other values require exact match.
                if ($completiondata->completionstate != $this->expectedcompletion) {
                    $allow = false;
                }
            }

            if ($not) {
                $allow = !$allow;
            }
        }

        return $allow;
    }

    /**
     * Obtains a string describing this restriction (whether or not
     * it actually applies). Used to obtain information that is displayed to
     * students if the activity is not available to them, and for staff to see
     * what conditions are.
     *
     * The $full parameter can be used to distinguish between 'staff' cases
     * (when displaying all information about the activity) and 'student' cases
     * (when displaying only conditions they don't meet).
     *
     * If implementations require a course or modinfo, they should use
     * the get methods in $info. They should not use any other functions that
     * might rely on modinfo, such as format_string.
     *
     * To work around this limitation, use the functions:
     *
     * description_cm_name()
     * description_format_string()
     * description_callback()
     *
     * These return special markers which will be added to the string and processed
     * later after modinfo is complete.
     *
     * @param bool $full Set true if this is the 'full information' view
     * @param bool $not Set true if we are inverting the condition
     * @param \core_availability\info $info Item we're checking
     * @return string Information string (for admin) about all restrictions on
     *                this item
     */
    public function get_description($full, $not, \core_availability\info $info) {
        global $DB;
        $str = 'requires_';
        $modulename = '';
        $coursename = '';

        // Get name for module.
        $cm = $DB->get_record('course_modules', ['id' => $this->cmid], '*', IGNORE_MISSING);
        if (!$cm || !empty($cm->deletioninprogress)) {
            $modulename = get_string('missing', 'availability_completion');
        } else {
            $modulename = $this->description_callback([
                'type' => 'cm',
                'cmid' => $this->cmid,
                'courseid' => $this->courseid,
            ]);
            $coursename = $this->description_callback([
                'type' => 'course',
                'cmid' => $this->cmid,
                'courseid' => $this->courseid,
            ]);
        }

        // Work out which lang string to use depending on required completion status.
        if ($not) {
            // Convert NOT strings to use the equivalent where possible.
            switch ($this->expectedcompletion) {
                case COMPLETION_INCOMPLETE:
                    $str .= \availability_completion\condition::get_lang_string_keyword(COMPLETION_COMPLETE);
                    break;
                case COMPLETION_COMPLETE:
                    $str .= \availability_completion\condition::get_lang_string_keyword(COMPLETION_INCOMPLETE);
                    break;
                default:
                    // The other two cases do not have direct opposites.
                    $str .= 'not_' . \availability_completion\condition::get_lang_string_keyword($this->expectedcompletion);
                    break;
            }
        } else {
            $str .= self::get_lang_string_keyword($this->expectedcompletion);
        }

        return get_string($str, 'availability_completionother', ['modulename' => $modulename, 'coursename' => $coursename]);
    }

    /**
     * Obtains a representation of the options of this condition as a string,
     * for debugging.
     *
     * @return string Text representation of parameters
     */
    protected function get_debug_string() {
        switch ($this->expectedcompletion) {
            case COMPLETION_COMPLETE:
                $type = 'COMPLETE';
                break;
            case COMPLETION_INCOMPLETE:
                $type = 'INCOMPLETE';
                break;
            case COMPLETION_COMPLETE_PASS:
                $type = 'COMPLETE_PASS';
                break;
            case COMPLETION_COMPLETE_FAIL:
                $type = 'COMPLETE_FAIL';
                break;
            default:
                throw new \coding_exception('Unexpected expected completion');
        }
        $cm = $this->cmid;
        return 'cm' . $cm . ' ' . $type;
    }

    /**
     * Saves tree data back to a structure object.
     *
     * @return stdClass Structure object (ready to be made into JSON format)
     */
    public function save(): \stdClass {
        return (object) [
            'type' => 'completion',
            'cm' => $this->cmid,
            'e' => $this->expectedcompletion,
        ];
    }

    /**
     * Updates the dependency ID for this condition.
     *
     * @param string $table The name of the database table
     * @param int $oldid The old ID to replace
     * @param int $newid The new ID to use
     * @return bool True if the ID was updated, false otherwise
     */
    public function update_dependency_id($table, $oldid, $newid) {
        if ($table === 'course_modules' && (int)$this->cmid === (int)$oldid) {
            $this->cmid = $newid;
            return true;
        } else {
            return false;
        }
    }

    /**
     * Returns a more readable keyword corresponding to a completion state.
     *
     * Used to make lang strings easier to read.
     *
     * @param int $completionstate COMPLETION_xx constant
     * @return string Readable keyword
     */
    protected static function get_lang_string_keyword(int $completionstate): string {
        switch ($completionstate) {
            case COMPLETION_INCOMPLETE:
                return 'incomplete';
            case COMPLETION_COMPLETE:
                return 'complete';
            case COMPLETION_COMPLETE_PASS:
                return 'complete_pass';
            case COMPLETION_COMPLETE_FAIL:
                return 'complete_fail';
            default:
                throw new \coding_exception('Unexpected completion state: ' . $completionstate);
        }
    }

    /**
     * Replace course module link placeholders with actual links.
     *
     * @param \course_modinfo $modinfo
     * @param \context $context
     * @param array $params
     * @return string
     */
    public static function get_description_callback_value(\course_modinfo $modinfo, \context $context, array $params): string {
        $type = $params[0];
        $cmid = $params[1];
        $courseid = $params[2];
        $modinfo = get_fast_modinfo($courseid);
        $course = $modinfo->get_course($courseid);
        $cm = $modinfo->get_cm($cmid);
        $format = course_get_format($course);
        $courseurl = $format->get_view_url($cm->sectionnum ?? 0);
        switch ($type) {
            case 'cm':
                $modulename = format_string($cm->get_name(), true, ['context' => $context]);
                if ($cm->has_view() && $cm->get_user_visible()) {
                    return \html_writer::link($cm->get_url(), $modulename, ['data-cm-name-for' => $cm->id]);
                } else {
                    return \html_writer::span($modulename, '', ['data-cm-name-for' => $cm->id]);
                }
            case 'course':
                return \html_writer::link($courseurl->out(), $course->fullname, ['data-course-name-for' => $course->id]);
        }
        return '';
        
    }
}
