<?php
namespace DNAPayments\Util;

class RequestException extends \Exception {
    private $status;
    private $data;

    public function __construct($data = null, $code_field = 'code', $default_message = 'Server Error')
    {
        $status = is_array($data) && isset($data['status']) ? $data['status'] : null;
        $response = is_array($data) && isset($data['response']) && is_array($data['response']) ? $data['response'] : [];
        $code = isset($response[$code_field]) && is_numeric($response[$code_field]) ? (int) $response[$code_field] : 400;
        $message = isset($response['message']) && is_string($response['message']) ? $response['message'] : $default_message;
        $this->data = $data;
        $this->status = $status;
        parent::__construct($message, $code);
    }

    public function getStatus() {
        return $this->status;
    }

    public function getData() {
        return $this->data;
    }
}