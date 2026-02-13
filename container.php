<?php

class Container
{
    private $instances = [];

    public function set($key, $resolve)
    {
        $this->instances[$key] = $resolve;
    }

    public function get($key)
    {
        if (isset($this->instances[$key])) {
            return call_user_func($this->instances[$key]);
        }

        if (class_exists($key)) {
            return $this->resolve($key);
        }

        throw new Exception("No se encontró el servicio o clase: {$key}");
    }

    private function resolve($class)
    {
        $reflection = new ReflectionClass($class);

        if (!$reflection->getConstructor()) {
            return new $class();
        }

        $constructor = $reflection->getConstructor();
        $parameters = $constructor->getParameters();

        $dependencies = array_map(function ($param) {
            $type = $param->getType();

            if ($type && !$type->isBuiltin()) {
                return $this->get($type->getName());
            }
        }, $parameters);

        return $reflection->newInstanceArgs($dependencies);
    }
}
