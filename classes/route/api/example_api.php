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
 * REST v2 API controller for local_teste.
 *
 * @package    local_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace local_teste\route\api;

use core\exception\access_denied_exception;
use core\router\require_login;
use core\router\route;
use core\router\schema\response\payload_response;
use core\router\scope\unscoped_resource;
use local_teste\service\example_service;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

defined('MOODLE_INTERNAL') || die();

/**
 * REST v2 API controller for local_teste.
 *
 * Mounted automatically by Moodle's router under /api/rest/v2/local_teste/....
 * Keep controllers thin: enforce auth/capabilities and delegate to Domain Services.
 *
 * @package    local_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class example_api {
    /**
     * Return summary data for the authenticated user.
     *
     * For internal browser fetch() calls keep #[unscoped_resource].
     * When exposing this route to third-party OAuth2 clients, replace #[unscoped_resource]
     * with #[scopeset(new \local_teste\route\scope\read())].
     *
     * @param ServerRequestInterface $request PSR-7 request.
     * @param ResponseInterface $response PSR-7 response.
     * @return payload_response
     */
    #[route(
        path: '/summary',
        method: ['GET'],
        title: 'Get Teste summary',
        description: 'Return enrolled course summary counts for local_teste.',
        requirelogin: new require_login(requirelogin: true, autologinguest: false),
    )]
    #[unscoped_resource]
    public function get_summary(
        ServerRequestInterface $request,
        ResponseInterface $response,
    ): payload_response {
        global $USER;

        if (!has_capability('local/teste:view', \context_system::instance())) {
            throw new access_denied_exception(
                'nopermissions',
                'error',
                '',
                get_capability_string('local/teste:view'),
            );
        }

        $service = \core\di::get(example_service::class);
        $summary = $service->get_summary((int) $USER->id);

        return new payload_response(
            payload: [
                'success' => true,
                'data' => $summary->to_array(),
            ],
            request: $request,
            response: $response,
        );
    }
}