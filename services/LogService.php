<?php
class LogService
{
    protected LogModel $logModel;

    public function __construct(LogModel $logModel)
    {
        $this->logModel = $logModel;
    }

    protected function getRequestContext(): array
    {
        return [
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
            'ua' => $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN',
        ];
    }

    public function logUserAction(array $data)
    {
        $context = $this->getRequestContext();
        return $this->logModel->saveUserLog([
            'user_id' => $data['user_id'],
            'action_by' => $data['action_by'],
            'action' => strtoupper($data['action']),
            'old_data' => $data['old_data'] ?? null,
            'new_data' => $data['new_data'] ?? null,
            'status' => $data['status'] ?? 'SUCCESS',
            'message' => $data['message'] ?? '',
            'ip_address' => $context['ip'],
            'user_agent' => $context['ua'],
        ]);
    }

    public function logBookAction(array $data)
    {
        return $this->logModel->saveBookLog([
            'book_id' => $data['book_id'],
            'action' => strtoupper($data['action']),
            'old_data' => $data['old_data'] ?? null,
            'new_data' => $data['new_data'] ?? null,
        ]);
    }

    public function logAuthAction(array $data)
    {
        $context = $this->getRequestContext();
        return $this->logModel->saveAuthLog([
            'user_id' => $data['user_id'] ?? null,
            'action' => strtoupper($data['action']),
            'status' => $data['status'] ?? 'FAILED',
            'message' => $data['message'] ?? '',
            'ip_address' => $context['ip'],
            'user_agent' => $context['ua'],
        ]);
    }
}
