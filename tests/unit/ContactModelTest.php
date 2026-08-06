<?php

use PHPUnit\Framework\TestCase;

class ContactModelTest extends TestCase
{
    public function testContactModelCanBeInstantiated(): void
    {
        $this->assertInstanceOf(\App\Models\ContactModel::class, new \App\Models\ContactModel());
    }
}
