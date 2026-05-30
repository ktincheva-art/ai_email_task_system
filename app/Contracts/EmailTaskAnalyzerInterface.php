<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
namespace App\Contracts;
use App\Models\IncomingEmail;

interface EmailTaskAnalyzerInterface { 
    public function analyze(IncomingEmail $email): array;
}
