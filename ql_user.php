<?php
include './user.php';
/**
 * ql nhieu user 1 luc
 */
session_start();
class QLUser
{
    //name, username, password
    public $users;
    // ham khoi tao
    public function __construct()
    {
        if (!isset($_SESSION['users'])) {
              $_SESSION['users'] = [
                [
                    'username' => 'admin',
                    'password' => '123456',
                    'name'     => 'admin'
                ],
                [
                    'username' => 'tranvanb',
                    'password' => 'mk456789',
                    'name'     => 'Trần Văn B'
                ],
                [
                    'username' => 'lethic',
                    'password' => 'lethic_pwd',
                    'name'     => 'Lê Thị C'
                ],
                [
                    'username' => 'phamvand',
                    'password' => 'dpham_2026',
                    'name'     => 'Phạm Văn D'
                ],
                [
                    'username' => 'hoangthie',
                    'password' => 'hoangE!@#',
                    'name'     => 'Hoàng Thị E'
                ]
            ];
        }
        $this->users =  $_SESSION['users'] ;
    }

    public function saveSession() {
        $_SESSION['users'] = $this->users;
    }

    public function insert($user) {
        /**
         * 1. kiem tra trung
         * 2. them vao
         * 
         */
        foreach($this->users as $item ) {
            if($item['username'] == $user->username) {
                echo "username ton tai";
                return false;
            }
        }
        //2 them user
        array_push($this->users, $user);
        echo "da them thanh cong";
        $this->saveSession();
        return true;
        
    }
    public function xuatThongTin () {
        foreach ($this->users as $user) {
            echo "
            <p> username:{$user['username']}</p>
            <p> name:{$user['name']}</p>
            <p> password:{$user['password']}</p>

        ";}
    }
}