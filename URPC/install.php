<?php
/*
 * Copyright (c) 2026 Stefan Crkvenjakov.
 * Part of the URPC project.
 * Github: https://github.com/ElStefanos/URPC
 * File: install.php
 */

use installer\interfaces\package\actions\IPostInstall;

class URPCInstall implements IPostInstall
{

    public function postInstall(int $packageId, string $packageName): bool
    {
        // Post install logic here
        return true;
    }
}
