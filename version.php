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
 * Customfield Semester Type
 *
 * @package   customfield_semester
 * @copyright 2026 Lena Herfeldt Universität Münster
 * @copyright 2025 Thomas Niedermaier Universität Münster
 * @copyright 2020 Justus Dieckmann WWU
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'customfield_semester';
$plugin->version   = 2026120200;     // The current plugin version (Date: YYYYMMDDXX).
$plugin->requires  = 2026042000;     // Requires 5.2 Moodle version.
$plugin->release = 'v5.3-r1';
$plugin->supported = [502, 503]; // Moodle 5.2 - 5.3.
$plugin->version   = 2026063000;     // The current plugin version (Date: YYYYMMDDXX).
$plugin->requires  = 2024100712;     // Requires 4.5 Moodle version.
$plugin->release = 'v5.2-r1';
$plugin->supported = [502, 502]; // Moodle 5.2.
$plugin->maturity = MATURITY_STABLE;
