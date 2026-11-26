<?php

namespace App\Helpers;

/**
 * Deserialization gadget class for object injection demonstration.
 * When unserialized, __destruct writes $content to $path.
 */
class FileWriter
{
    public $path;
    public $content;

    public function __destruct()
    {
        if ($this->path && $this->content) {
            @file_put_contents($this->path, $this->content);
        }
    }
}
