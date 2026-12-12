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
 * Main page presenter for local_teste.
 *
 * @package    local_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace local_teste\output;

use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;
use local_teste\dto\summary_dto;
use local_teste\route\api\example_api;

defined('MOODLE_INTERNAL') || die();

/**
 * Main page presenter mapping summary_dto to Mustache template context.
 *
 * @package    local_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class main_page implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param summary_dto $summary Summary snapshot from example_service.
     */
    public function __construct(
        private readonly summary_dto $summary,
    ) {
    }

    /**
     * Export data for templates/main_page.mustache.
     *
     * @param renderer_base $output Core renderer.
     * @return array<string, mixed>
     */
    public function export_for_template(renderer_base $output): array {
        return $this->to_template_context();
    }

    /**
     * Build template context array for templates/main_page.mustache.
     *
     * @return array<string, mixed>
     */
    public function to_template_context(): array {
        $context = [
            'heading' => get_string('pluginname', 'local_teste'),
            'coursecount' => $this->summary->coursecount,
            'userid' => $this->summary->userid,
            'generatedat' => userdate($this->summary->generatedat),
        ];
        $context['apiurl'] = \core\router\util::get_path_for_callable([example_api::class, 'get_summary'])->out(false);

        return $context;
    }
}