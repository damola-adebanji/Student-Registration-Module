<?php

set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);
    http_response_code(500);
    echo '<p>Sorry, something went wrong. Please try again later.</p>';
});