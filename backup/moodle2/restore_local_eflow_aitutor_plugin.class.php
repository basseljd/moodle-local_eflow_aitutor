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
 * Restore plugin class for local_eflow_aitutor.
 *
 * @package    local_eflow_aitutor
 * @copyright  2025 Nawaz Sharif <shasharif02@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/backup/moodle2/restore_local_plugin.class.php');

/**
 * Restore plugin class that provides the necessary information for course restores.
 */
class restore_local_eflow_aitutor_plugin extends restore_local_plugin {
    /**
     * Define the plugin structure for restore.
     *
     * @return array Array of restore_path_element objects.
     */
    protected function define_course_plugin_structure() {
        $paths = [];

        // Define path for our settings.
        $paths[] = new restore_path_element(
            'eflow_aitutor_course',
            $this->get_pathfor('/eflow_aitutor_course')
        );

        return $paths;
    }

    /**
     * Process the eflow_aitutor_course element during restore.
     *
     * @param array $data The data from the backup file.
     */
    public function process_eflow_aitutor_course($data) {
        global $DB;

        $data = (object)$data;
        $oldid = $data->id;

        // Get the new course ID.
        $newcourseid = $this->task->get_courseid();

        // Check if a record already exists for this course (e.g., if restoring over existing course).
        $existing = $DB->get_record('local_eflow_aitutor_course', ['courseid' => $newcourseid]);

        $now = time();

        if ($existing) {
            // Update existing record with restored values.
            $existing->enabled = $data->enabled;
            $existing->timemodified = $now;
            $DB->update_record('local_eflow_aitutor_course', $existing);
            $newid = $existing->id;
        } else {
            // Create new record.
            $record = new stdClass();
            $record->courseid = $newcourseid;
            $record->enabled = $data->enabled;
            $record->timecreated = $now;
            $record->timemodified = $now;
            $newid = $DB->insert_record('local_eflow_aitutor_course', $record);
        }

        // Map old ID to new ID.
        $this->set_mapping('eflow_aitutor_course', $oldid, $newid);
    }
}
