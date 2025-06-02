<?php

class AuthLogModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function save($user_id, $action, $message)
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
        $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';

        $sql = "INSERT INTO auth_logs 
            (user_id, log_action, log_message, ip_address, user_agent, log_date) 
            VALUES (:user_id, :action, :message, :ip, :agent, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':ip', $ip);
        $stmt->bindParam(':agent', $agent);

        $stmt->execute();
    }
}
