<?php
// config/router.php
class Router {
    private static $routes = [
        // Autenticação
        'GET' => [
            'auth/login' => 'AuthController@login',
            'auth/logout' => 'AuthController@logout',
            'auth/register' => 'AuthController@register',
        ],
        
        // Dashboard
        'GET' => [
            'dashboard' => 'DashboardController@index',
            'dashboard/concluir-alerta/{id}' => 'DashboardController@concluirAlerta',
        ],
        
        // Pacientes
        'GET' => [
            'paciente' => 'PacienteController@index',
            'paciente/cadastrar' => 'PacienteController@cadastrar',
            'paciente/editar/{id}' => 'PacienteController@editar',
            'paciente/visualizar/{id}' => 'PacienteController@visualizar',
        ],
        
        'POST' => [
            'paciente/cadastrar' => 'PacienteController@cadastrar',
            'paciente/editar/{id}' => 'PacienteController@editar',
        ],
        
        // Consultas
        'GET' => [
            'consulta' => 'ConsultaController@index',
            'consulta/agendar' => 'ConsultaController@agendar',
            'consulta/registrar/{id}' => 'ConsultaController@registrar',
            'consulta/visualizar/{id}' => 'ConsultaController@visualizar',
            'consulta/cancelar/{id}' => 'ConsultaController@cancelar',
        ],
        
        'POST' => [
            'consulta/agendar' => 'ConsultaController@agendar',
            'consulta/registrar/{id}' => 'ConsultaController@registrar',
        ],
        
        // Vacinas
        'GET' => [
            'vacina' => 'VacinaController@index',
            'vacina/aplicar' => 'VacinaController@aplicar',
            'vacina/calendario' => 'VacinaController@calendario',
        ],
        
        'POST' => [
            'vacina/aplicar' => 'VacinaController@aplicar',
        ],
        
        // Relatórios
        'GET' => [
            'relatorio' => 'RelatorioController@index',
            'relatorio/gerar' => 'RelatorioController@gerar',
        ]
    ];
    
    public static function route($method, $uri) {
        // Remove query string
        $uri = strtok($uri, '?');
        
        // Remove base path if exists
        $basePath = '/hospital_lucracia_paim/public/';
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        
        // Remove leading/trailing slashes
        $uri = trim($uri, '/');
        
        // Check for exact match
        if (isset(self::$routes[$method][$uri])) {
            return self::$routes[$method][$uri];
        }
        
        // Check for parameterized routes
        foreach (self::$routes[$method] as $route => $handler) {
            $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $route);
            $pattern = "#^$pattern$#";
            
            if (preg_match($pattern, $uri, $matches)) {
                // Remove numeric indexes
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                return ['handler' => $handler, 'params' => $params];
            }
        }
        
        // Default route
        return ['handler' => 'DashboardController@index', 'params' => []];
    }
}