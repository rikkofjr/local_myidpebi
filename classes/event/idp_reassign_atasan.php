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

namespace local_myidpebi\event;

defined('MOODLE_INTERNAL') || die();

/**
 * Event triggered when an IDP supervisor/mentor is reassigned by an administrator.
 *
 * @package    local_myidpebi
 * @copyright  2026 My IDP EBI
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class idp_reassign_atasan extends \core\event\base {

    /**
     * Initialise event metadata.
     */
    protected function init() {
        $this->data['objecttable'] = 'local_myidpebi';
        $this->data['crud'] = 'u';
        $this->data['edulevel'] = self::LEVEL_OTHER;
    }

    /**
     * Return localised event name.
     *
     * @return string
     */
    public static function get_name() {
        return get_string('myidpebi:event_idp_reassign_atasan', 'local_myidpebi');
    }

    /**
     * Returns description of what happened.
     *
     * @return string
     */
    public function get_description() {
        $oldsupervisorid = $this->other['oldsupervisorid'] ?? 0;
        $newsupervisorid = $this->other['newsupervisorid'] ?? 0;
        $reason = $this->other['reason'] ?? '';

        $desc = 
            "Pada dokumen IDP dengan ID '{$this->objectid}'"
            . " '" . get_string('myidpebi:event_idp_reassign_atasan', 'local_myidpebi') . " ' dari user ID '{$oldsupervisorid}' menjadi user ID '{$newsupervisorid}'.";
        if ($reason !== '') {
            $desc .= " Alasan: {$reason}";
        }
        return $desc;
    }

    /**
     * Return URL related to the action.
     *
     * @return \moodle_url
     */
    public function get_url() {
        return new \moodle_url('/local/myidpebi/view_details.php', ['id' => $this->objectid]);
    }

    /**
     * Custom validation for required event fields.
     *
     * @throws \coding_exception
     */
    protected function validate_data() {
        parent::validate_data();

        if (empty($this->relateduserid)) {
            throw new \coding_exception('The \'relateduserid\' must be set.');
        }
        if (!isset($this->other['oldsupervisorid'])) {
            throw new \coding_exception('The \'oldsupervisorid\' value must be set in other.');
        }
        if (!isset($this->other['newsupervisorid'])) {
            throw new \coding_exception('The \'newsupervisorid\' value must be set in other.');
        }
        // if (!isset($this->other['reason']) || trim((string)$this->other['reason']) === '') {
        //     throw new \coding_exception('The \'reason\' value must be set in other.');
        // }
    }
}
