<?php

namespace Ndtpro\NjScreenshot\Events;

class ScreenshotProcessed
{
    public function __construct(
        public array $data
    ) {}
}
