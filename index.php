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
 * Main entrypoint for local_teste.
 *
 * @package    local_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

require_once(__DIR__ . '/../../config.php');

require_login();
$context = \context_system::instance();
require_capability('local/teste:view', $context);

$PAGE->set_url(new \moodle_url('/local/teste/index.php'));
$PAGE->set_context($context);
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('pluginname', 'local_teste'));
$PAGE->set_heading(get_string('pluginname', 'local_teste'));

$service = \core\di::get(\local_teste\service\example_service::class);
$summary = $service->get_summary((int) $USER->id);
$page = new \local_teste\output\main_page($summary);

echo $OUTPUT->header();
echo $OUTPUT->render($page);
echo $OUTPUT->footer();
