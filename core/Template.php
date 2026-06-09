<?php

namespace core;

class Template
{
    protected $path;
    protected $params;
    public function __construct($path)
    {
        $this->path = $path;
        $this->params = [];
    }
    public function setParam($name,$value)
    {
        $this->params[$name] = $value;
    }
    public function setParams($params)
    {
        foreach ($params as $name => $value)
            $this->setParam($name,$value);
    }
    public function getHTML()
    {
        // Use a closure to isolate variable scope; avoids extract() overwriting superglobals.
        $render = static function (array $__params, string $__path): string {
            foreach ($__params as $__key => $__val) {
                $$__key = $__val;
            }
            unset($__params, $__key, $__val);
            ob_start();
            include $__path;
            return (string) ob_get_clean();
        };
        return $render($this->params, $this->path);
    }
}