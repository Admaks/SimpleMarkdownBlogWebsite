<?php

use Random\RandomException;

require_once __DIR__ . '/../utils.php';
require_once __DIR__ . '/../../config/database.php';

/**
 * 账户管理核心类
 * 负责用户登录验证、会话/Cookie 管理、邀请码生成/管理、账户信息修改等功能
 */
class Account
{
    private string $username;
    private int $id;

    /**
     * 获取用户名
     * @return string 用户名
     */
    public function get_username(): string
    {
        return $this->username;
    }

    /**
     * 获取用户ID
     * @return int 用户ID
     */
    public function get_id(): int
    {
        return $this->id;
    }

    /**
     * 生成登录Token并设置Cookie
     * 生成随机Token存入数据库，同时设置有效期180天的Cookie
     */
    public function set_cookie(): void
    {
        try {
            $token = bin2hex(random_bytes(100));
        } catch (RandomException $e) {
            http_response_code(500);
            die();
        }

        global $connect;
        $connect->query("REPLACE INTO users_token (id, cookie) VALUES ($this->id, '$token')");

        setcookie("token", $token, time() + (86400 * 180), "/");
    }

    /**
     * 将当前账户实例存入Session
     */
    private function set_session(): void
    {
        $_SESSION['account'] = $this;
    }

    /**
     * 修改用户名
     * @param string $username 新用户名
     * @return bool 修改是否成功
     */
    public function set_username(string $username): bool
    {
        global $connect;
        $query = $connect->prepare("UPDATE users SET username = ? WHERE id = $this->id");
        $query->execute([$username]);
        if ($query->affected_rows < 0) {
            return false;
        }
        $this->username = $username;
        $this->set_session();
        return true;
    }

    /**
     * 修改用户密码
     * @param string $password 明文密码
     * @return bool 始终返回true（修改逻辑内置校验）
     */
    public function set_password(string $password): bool
    {
        global $connect;
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $query = $connect->prepare("UPDATE users SET password_hash = ? WHERE id = $this->id");
        $query->bind_param("s", $password_hash);
        $query->execute();

        Account::clear_environment();
        return true;
    }

    /**
     * 删除未使用的邀请码
     * @param string $code 邀请码
     * @return bool 删除是否成功（影响行数>0则成功）
     */
    public function delete_invite_code(string $code): bool
    {
        global $connect;
        $query = $connect->prepare("DELETE FROM invitation 
            WHERE invitor = $this->id and invitee is null and code = ?");
        $query->bind_param("s", $code);
        $query->execute();
        if ($query->affected_rows <= 0) {
            return false;
        } else {
            return true;
        }
    }

    /**
     * 从Cookie中的Token获取账户实例
     * @return Account|null 账户实例（Token无效/不存在则返回null）
     */
    public static function from_cookie(): Account|null
    {
        if (!isset($_COOKIE["token"])) {
            return null;
        }
        global $connect;
        $token = $_COOKIE["token"];
        $prepare = $connect->prepare("SELECT * FROM users_token WHERE cookie = ?");
        $prepare->bind_param("s", $token);
        $prepare->execute();
        $result = $prepare->get_result();

        if ($result->num_rows == 0) {
            return null;
        }

        $row = $result->fetch_assoc();

        $account = new Account();
        $account->id = $row["id"];

        $query = $connect->query("SELECT * FROM users WHERE id = $account->id");

        if (!$query || $query->num_rows == 0) {
            return null;
        }

        $account->username = $query->fetch_assoc()["username"];
        $account->set_session();
        return $account;
    }

    /**
     * 从Session中获取账户实例
     * @return Account|null 账户实例（Session无数据则返回null）
     */
    public static function from_session(): Account|null
    {
        if (!isset($_SESSION['account'])) {
            return null;
        }
        return $_SESSION['account'];
    }

    /**
     * 优先从Session、再从Cookie获取账户实例
     * @return Account|null 账户实例（均无则返回null）
     */
    public static function from_environment(): Account|null
    {
        $account = self::from_session();
        if (isset($account)) {
            return $account;
        }
        return self::from_cookie();
    }

    /**
     * 清空账户相关的Session和Cookie
     * 删除Session数据、数据库Token记录，并清空Cookie
     */
    public static function clear_environment(): void
    {
        unset($_SESSION['account']);
        if (!isset($_COOKIE["token"])) {
            return;
        }

        global $connect;
        $query = $connect->prepare("DELETE FROM users_token WHERE cookie = ?");
        $query->bind_param("s", $_COOKIE["token"]);
        $query->execute();
        error_log($query->error);
    }

    /**
     * 私有构造方法，禁止外部实例化
     */
    private function __construct()
    {
    }

    /**
     * 获取当前请求的Token Cookie值
     * @return string|null Cookie中的Token（不存在则返回null）
     */
    public function get_cookie(): ?string
    {
        return $_COOKIE["token"];
    }

    /**
     * 通过用户名+密码验证并获取账户实例
     * @param string $username 用户名
     * @param string $password 明文密码
     * @return Account|null 账户实例（验证失败则返回null）
     */
    public static function from_username_password(string $username, string $password): ?Account
    {
        global $connect;

        $account = new Account();
        $account->username = $username;

        $query = $connect->prepare("select * from users where username = ?");
        $query->bind_param("s", $account->username);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows == 0) {
            return null;
        }

//        echo password_hash($password, PASSWORD_DEFAULT);

        while ($row = $result->fetch_assoc()) {
//            echo $row["password_hash"];

            if (password_verify($password, $row["password_hash"])) {
                $account->id = $row["id"];
                $account->set_session();
                return $account;
            }
        }

        return null;
    }

    /**
     * 通过用户ID获取账户实例
     * @param int $id 用户ID
     * @return Account|null 账户实例（ID不存在则返回null）
     */
    public static function from_id(int $id): Account|null
    {
        global $connect;

        $account = new Account();
        $account->id = $id;

        $query = $connect->prepare("select * from users where id = ?");
        $query->bind_param("i", $account->id);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows == 0) {
            return null;
        }

        $row = $result->fetch_assoc();
        $account->username = $row["username"];

        return $account;
    }

    /**
     * 生成邀请码（最多尝试20次保证唯一性）
     * @return string|null 生成的邀请码（容量不足/生成失败则返回null）
     */
    public function invite(): ?string
    {
        global $connect;
        $invite_capacity = $this->invite_capacity();
        $generatedCount = $this->invite_count();

        if ($invite_capacity <= 0) {
            return null;
        }

        if ($generatedCount >= $invite_capacity) {
            return null;
        }

        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charsLength = strlen($chars);

        for ($test = 0; $test < 20; $test++) {
            $randomStr = '';
            for ($i = 0; $i < 15; $i++) {
                try {
                    $randomStr .= $chars[random_int(0, $charsLength - 1)];
                } catch (RandomException $e) {
                    return null;
                }
            }

            // 插入邀请码
            $insertStmt = $connect->prepare("INSERT INTO invitation (invitor, code) VALUES (?, ?)");
            $insertStmt->bind_param("is", $this->id, $randomStr);
            if ($insertStmt->execute()) {
                $insertStmt->close();
                return $randomStr;
            }
            $insertStmt->close();
        }

        return null;
    }

    /**
     * 判断当前用户是否为管理员
     * @return bool 是否为管理员
     */
    public function is_admin(): bool
    {
        global $connect;
        $query = $connect->prepare("SELECT * FROM administrators WHERE uid = ?");
        $query->execute([$this->id]);
        $result = $query->get_result();
        if ($result->num_rows == 0) {
            return false;
        }
        return true;
    }

    /**
     * 计算用户可生成的邀请码容量
     * 管理员无上限，普通用户为注册满的整月数
     * @return int 邀请码可生成数量
     */
    public function invite_capacity(): int
    {
        if ($this->is_admin()) {
            return PHP_INT_MAX;
        }

        global $connect;
        $userStmt = $connect->prepare("SELECT created_at FROM users WHERE id = ?");
        $userStmt->bind_param("i", $this->id);
        $userStmt->execute();
        $userResult = $userStmt->get_result();
        $userData = $userResult->fetch_assoc();
        $userStmt->close();

        // 2. 计算注册满的整月数（兼容不同月份天数）
        $registerTime = new DateTime($userData['created_at']);
        $currentTime = new DateTime();
        $interval = $registerTime->diff($currentTime);

        // 计算满整月数：年份差*12 + 月份差（需满足天数≥注册日，否则减1）
        $fullMonths = $interval->y * 12 + $interval->m;
        $registerDay = (int)$registerTime->format('d');
        $currentDay = (int)$currentTime->format('d');
        if ($currentDay < $registerDay) {
            $fullMonths = max(0, $fullMonths - 1);
        }
        return $fullMonths;
    }

    /**
     * 统计用户已生成的邀请码总数
     * @return int 已生成的邀请码数量
     */
    public function invite_count(): int
    {
        global $connect;
        $countStmt = $connect->prepare("SELECT COUNT(*) as total FROM invitation WHERE invitor = ?");
        $countStmt->bind_param("i", $this->id);
        $countStmt->execute();
        $countResult = $countStmt->get_result();
        $countData = $countResult->fetch_assoc();
        $countStmt->close();
        return (int)$countData['total'];
    }

    /**
     * 获取用户所有邀请码列表
     * @return array|null 邀请码数据数组（无数据则返回null）
     */
    public function invite_code(): ?array
    {
        global $connect;
        $query = $connect->prepare("select * from invitation where invitor = ?");
        $query->execute([$this->id]);
        $result = $query->get_result();
        return $result->fetch_all();
    }

    /**
     * 创建新用户账户
     * @param string $username 用户名
     * @param string $password 明文密码
     * @return Account|null 新账户实例（创建失败则返回null）
     */
    public static function new_account(string $username, string $password): ?Account
    {
        global $connect;
        $account = new Account();
        $account->username = $username;
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $query = $connect->prepare("insert into users (username, password_hash) values (?, ?)");
        $query->bind_param("ss", $username, $password_hash);

        try {
            $query->execute();
            $account->id = $connect->insert_id;
        } catch (exception $e) {
            return null;
        }
        return $account;
    }

    /**
     * 通过邀请码创建新用户
     * @param string $username 新用户名
     * @param string $password 明文密码
     * @param string $invite_code 有效的邀请码
     * @return Account|null 新账户实例（邀请码无效/创建失败则返回null）
     */
    public static function invite_account(string $username, string $password, string $invite_code): ?Account
    {
        global $connect;
        $prepare = $connect->prepare("select * from invitation where code = ? and invitee is null");
        $prepare->execute([$invite_code]);
        $result = $prepare->get_result();
        if ($result->num_rows == 0) {
            return null;
        }
        $account = Account::new_account($username, $password);
        if ($account === null) {
            return null;
        }
        $prepare = $connect->prepare("update invitation set invitee = ? where code = ?");
        $prepare->execute([$account->id, $invite_code]);
        return $account;
    }

    /**
     * 统计系统用户总数
     * @return int|null 用户总数（查询失败则返回null）
     */
    public static function count_users_statics(): ?int
    {
        global $connect;

        $prepare = $connect->prepare("SELECT COUNT(*) as users_count FROM users");
        $prepare->execute();
        $result = $prepare->get_result();
        if ($result->num_rows == 0) {
            return null;
        }
        return $result->fetch_assoc()["users_count"];
    }
}
