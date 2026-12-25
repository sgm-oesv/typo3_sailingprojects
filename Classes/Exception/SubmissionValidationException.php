<?php

declare(strict_types=1);

namespace Sgmoesv\Sailingprojects\Exception;

final class SubmissionValidationException extends \RuntimeException
{
    public function __construct(private readonly array $errors)
    {
        parent::__construct('The project submission is invalid.');
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
