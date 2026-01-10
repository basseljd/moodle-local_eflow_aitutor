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
 * Backup plugin class for local_eflow_aitutor.
 *
 * @package    local_eflow_aitutor
 * @copyright  2025 Nawaz Sharif <shasharif02@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/backup/moodle2/backup_local_plugin.class.php');

/**
 * Backup plugin class that provides the necessary information for course backups.
 */
class backup_local_eflow_aitutor_plugin extends backup_local_plugin {
    /**
     * Define the plugin structure for backup.
     *
     * @return backup_plugin_element The plugin element.
     */
    protected function define_course_plugin_structure() {
        // Define the virtual plugin element with no conditions.
        $plugin = $this->get_plugin_element(null, null, null);

        // Create the plugin wrapper element.
        $pluginwrapper = new backup_nested_element($this->get_recommended_name());

        // Connect the wrapper to the plugin.
        $plugin->add_child($pluginwrapper);

        // Define the eflow_aitutor_course element with its source.
        $eflowsettings = new backup_nested_element('eflow_aitutor_course', ['id'], [
            'courseid',
            'enabled',
            'timecreated',
            'timemodified',
        ]);

        // Add the settings element to the wrapper.
        $pluginwrapper->add_child($eflowsettings);

        // Set the source table.
        $eflowsettings->set_source_table('local_eflow_aitutor_course', [
            'courseid' => backup::VAR_COURSEID,
        ]);

        // No file annotations needed.
        // No ID annotations needed (no user data).

        return $plugin;
    }
}
