<?php

namespace App\Exceptions;

use Exception;
use Throwable;
use Symfony\Component\HttpFoundation\Response;

class MyException extends Exception
{
    public int $status;
    public mixed $data;
    public array $errors;

    /**
     * Constructor for MyException
     * 
     * @param string $message The error message
     * @param int $status HTTP status code (default 400 Bad Request)
     * @param mixed|null $data Additional data to return (optional)
     * @param array $errors Validation or other error details (optional)
     * @param Throwable|null $previous Previous exception for chaining (optional)
     */
    public function __construct(
        string $message,
        int $status = Response::HTTP_BAD_REQUEST,
        mixed $data = null,
        array $errors = [],
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $status, $previous);
        $this->status = $status;
        $this->data = $data;
        $this->errors = $errors;
    }

    /**
     * Static helper method to throw the exception easily
     * 
     * Usage: throw MyException::throw('Message', $data, 400, $errors);
     * 
     * @param string $message The error message
     * @param mixed|null $data Additional data to return (optional)
     * @param int $status HTTP status code (default 400 Bad Request)
     * @param array $errors Validation or other error details (optional)
     * @param Throwable|null $previous Previous exception for chaining (optional)
     * @return self
     */
    public static function throw(
        string $message,
        mixed $data = null,
        int $status = Response::HTTP_BAD_REQUEST,
        array $errors = [],
        ?Throwable $previous = null
    ): self {
        return new self($message, $status, $data, $errors, $previous);
    }
}
