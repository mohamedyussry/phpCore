<?php

namespace Core;

class Controller {
    protected $response;

    public function __construct() {
        $this->response = new Response();
    }

    protected function render($view, $params = [], $layout = 'main') {
        return $this->response->render($view, $params, $layout);
    }

    protected function json($data, $status = 200) {
        return $this->response->json($data, $status);
    }
}
