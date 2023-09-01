<?php
declare(strict_types=1);

namespace App\Exception;

use Cake\Http\Exception\HttpException;
use Throwable;

/**
 * Class UnprocessableEntityException
 * @package App\Exception
 */
class UnprocessableEntityException extends HttpException
{
    /**
     * @inheritDoc
     */
    protected $_defaultCode = 422;

    /**
     * @inheritDoc
     */
    protected $_messageTemplate = 'Unprocessable entity';

    /**
     * @var
     */
    protected $_validationErrors;

    /**
     * Constructor
     *
     * @param   array            $errors    The entity errors,
     * @param   string|null      $message   If no message is given 'Unprocessable entity' will be the message
     * @param   int|null         $code      Status code, defaults to 422
     * @param   \Throwable|null  $previous  The previous exception.
     */
    public function __construct(
        array $errors,
        ?string $message = null,
        ?int $code = null,
        ?Throwable $previous = null
    ) {
        if (empty($message)) {
            $message = $this->_messageTemplate;
        }

        $this->_validationErrors = $errors;

        parent::__construct($message, $code, $previous);
    }

    /**
     * @return mixed
     */
    public function getValidationErrors()
    {
        return $this->_validationErrors;
    }
}
