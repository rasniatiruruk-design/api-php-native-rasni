<?php
namespace Src\Controllers;

use Src\Helpers\Response;

class VersionController extends BaseController {
    public function show() {
        $this->ok(['version' => 'v1.0.0']);
    }
}