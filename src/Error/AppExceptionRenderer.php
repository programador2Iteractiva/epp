<?php
declare(strict_types=1);

namespace App\Error;

use App\Exception\UnprocessableEntityException;
use Cake\Error\ExceptionRenderer;

/**
 * Class AppExceptionRenderer
 * @package App\Error
 */
class AppExceptionRenderer extends ExceptionRenderer
{
    /**
     * Renders a custom response for validation errors.
     *
     * @param \App\Exception\UnprocessableEntityException $exception The exception.
     *
     * @return \Cake\Http\Response
     */
    public function unprocessableEntity(UnprocessableEntityException $exception)
    {
        $code = $this->_code($exception);
        $method = $this->_method($exception);
        $template = $this->_template($exception, $method, $code);

        $message = $this->_message($exception, $code);

        $response = $this->controller->getResponse();
        foreach ((array)$exception->responseHeader() as $key => $value) {
            $response = $response->withHeader($key, $value);
        }
        $this->controller->setResponse($response->withStatus($code));

        $viewVars = [
            'code' => $code,
            'message' => $message,
            'errors' => $exception->getValidationErrors(),
        ];
        $serialize = ['code', 'message', 'error', 'errors'];

        $this->controller->set($viewVars);
        $this->controller->viewBuilder()->setOption('serialize', $serialize);

        return $this->_outputMessage($template);
    }
}
