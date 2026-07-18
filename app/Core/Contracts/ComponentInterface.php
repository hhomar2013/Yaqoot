<?php
namespace App\Core\Contracts;

interface ComponentInterface
{
    public function submit(): void;
    public function save(): void;
    public function edit($id): void;
    public function update(): void;
    public function delete($id): void;
    public function cancel(): void;
}