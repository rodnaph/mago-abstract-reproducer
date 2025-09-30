<?php

namespace Rod\AbstractClassReproducer\App;

class File
{
    public function foo(): void
    {
        $class = new Implementation();
        $class();
    }
}
