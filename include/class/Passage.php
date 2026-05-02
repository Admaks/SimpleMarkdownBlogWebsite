<?php
require_once __DIR__ . '/../utils.php';
global $PROJECT_ROOT_DIR;
require_once $PROJECT_ROOT_DIR . '/config/database.php';

/**
 * 文章/段落管理核心类
 * 负责文章的增删改查、收藏、访问权限、数据统计及热门推荐等功能
 */
class Passage
{
    private int $pid;      // 文章ID
    private int $uid;      // 文章作者ID
    private array $data;   // 文章完整数据（content/public/name等）
    private bool $is_fetched; // 是否已从数据库加载文章数据

    /**
     * 获取文章ID
     * @return int 文章ID
     */
    public function get_pid()
    {
        return $this->pid;
    }

    /**
     * 获取文章作者ID
     * @return int 作者用户ID
     */
    public function get_uid()
    {
        return $this->uid;
    }

    /**
     * 检查并触发数据加载（私有）
     * 已加载则返回自身，未加载则执行fetch
     * @return Passage|null 文章实例（加载失败返回null）
     */
    private function need_fetch(): ?Passage
    {
        if ($this->is_fetched) {
            return $this;
        }
        return $this->fetch();
    }

    /**
     * 从数据库加载文章数据
     * @return Passage|null 文章实例（查询失败/无数据返回null）
     */
    public function fetch(): ?Passage
    {
        global $connect;

        $sql = $connect->prepare("SELECT * FROM passage WHERE pid = ?");

        if (!$sql->execute([$this->pid])) {
            return null;
        }
        $result = $sql->get_result();
        if ($result->num_rows == 0) {
            return null;
        }

        $row = $result->fetch_assoc();

        return $this->load_data($row['uid'], $row);
    }

    /**
     * 加载并验证文章数据（私有）
     * @param int $uid 作者ID
     * @param array $data 文章原始数据
     * @return Passage|null 文章实例（数据验证失败返回null）
     */
    private function load_data(int $uid, array $data): ?Passage
    {
        if (!self::verify_data($data)) {
            return null;
        }

        $this->is_fetched = true;
        $this->data = $data;
        $this->uid = $uid;
        return $this;
    }

    /**
     * 验证文章数据是否包含必填字段（私有静态）
     * 校验content/public/name字段是否存在
     * @param mixed $data 待验证数据
     * @return bool 验证结果（true=合规）
     */
    private static function verify_data($data): bool
    {
        return isset($data['content'], $data['public'], $data['name']);
    }

    /**
     * 补全文章数据（私有）
     * 用已加载的数据填充传入数据的缺失字段
     * @param array $data 待补全数据
     * @return array|null 补全后的数据（加载失败返回null）
     */
    private function complete_data(array $data): ?array
    {
        if ($this->need_fetch() === null) {
            return null;
        }

        foreach ($this->data as $key => $value) {
            if (!isset($data[$key])) {
                $data[$key] = $value;
            }
        }
        return $data;
    }

    /**
     * 私有构造方法
     * 仅通过from_pid创建实例，初始化文章ID并标记未加载数据
     * @param int $pid 文章ID
     */
    private function __construct(int $pid)
    {
        $this->pid = $pid;
        $this->is_fetched = false;
    }

    /**
     * 收藏文章
     * @param int $uid 收藏者用户ID
     * @return bool 收藏是否成功
     */
    public function star(int $uid): bool
    {
        global $connect;
        $prepare = $connect->prepare("insert into bookmark(pid, uid) values(?, ?)");
        if (!$prepare->execute([$this->pid, $uid])) {
            return false;
        }
        return true;
    }

    /**
     * 切换收藏/取消收藏状态
     * 先尝试收藏，失败则尝试取消收藏
     * @param int $uid 操作用户ID
     * @return bool|null 收藏成功=true，取消成功=false，均失败=null
     */
    public function star_or_unstar(int $uid): ?bool
    {
        if ($this->star($uid)) {
            return true;
        }
        if ($this->unstar($uid)) {
            return false;
        }
        return null;
    }

    /**
     * 取消收藏文章
     * @param int $uid 取消收藏的用户ID
     * @return bool 取消是否成功（无记录也返回false）
     */
    public function unstar(int $uid): bool
    {
        global $connect;
        $prepare = $connect->prepare("delete from bookmark where uid = ? and pid = ?");
        if (!$prepare->execute([$uid, $this->pid])) {
            return false;
        } else if ($prepare->affected_rows == 0) {
            return false;
        }
        return true;
    }

    /**
     * 检查指定用户是否收藏该文章
     * @param int $uid 待检查用户ID
     * @return bool 是否已收藏
     */
    public function is_stared(int $uid): bool
    {
        global $connect;
        $prepare = $connect->prepare("select * from bookmark where uid = ? and pid = ?");
        $prepare->execute([$uid, $this->pid]);
        $result = $prepare->get_result();
        if ($result->num_rows > 0) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * 统计文章被收藏的总数
     * @return int|null 收藏数（查询失败返回null）
     */
    public function count_stars(): ?int
    {
        global $connect;
        $prepare = $connect->prepare("select count(*) from bookmark where pid = ?");
        $prepare->execute([$this->pid]);
        $result = $prepare->get_result();
        if ($result->num_rows > 0) {
            return $result->fetch_row()[0];
        }
        return null;
    }

    /**
     * 更新文章数据
     * 数据不全则自动补全，仅允许作者修改
     * @param array $data 待更新的文章数据
     * @param int|null $uid 作者ID（默认使用文章原作者）
     * @return Passage|null 文章实例（更新失败返回null）
     */
    public function set($data, ?int $uid = null): null|Passage
    {
        if ($uid === null) {
            $uid = $this->uid;
        }

        if (!self::verify_data($data)) {
            $data = $this->complete_data($data);
        }

        global $connect;
        $prepare = $connect->prepare("update passage set content = ?, public = ?, name = ?," .
            " update_time = current_timestamp() where uid = ? and pid = ?");
        $prepare->execute([$data['content'], $data['public'], $data['name'], $uid, $this->pid]);
        if ($prepare->affected_rows == 0) {
            return null;
        }
        $this->data = $data;
        return $this;
    }

    /**
     * 获取文章完整数据
     * 自动触发数据加载，未加载成功则返回null
     * @return array|null 文章数据（加载失败返回null）
     */
    public function get(): ?array
    {
        $this->need_fetch();
        return $this->is_fetched ? $this->data : null;
    }

    /**
     * 访问文章（增加访问量）
     * 验证访问权限，无权限则返回null
     * @param int|null $uid 访问者ID（null则仅检查公开状态）
     * @return array|null 文章数据（无权限/失败返回null）
     */
    public function visit(?int $uid = null): array|null
    {
        if ($this->need_fetch() === null) {
            return null;
        }

        if ($uid !== null && !$this->visitable($uid)) {
            return null;
        }

        global $connect;
        $result = $connect->query("update passage set visit_count = visit_count + 1 where pid = $this->pid");
        if (!isset($result)) {
            return null;
        }
        return $this->get();
    }

    /**
     * 检查/获取文章作者
     * @param int|null $uid 待验证的用户ID（null则返回作者ID）
     * @return bool|int 传uid返回是否为作者（bool），不传返回作者ID（int）；加载失败返回false
     */
    public function owner(?int $uid): bool|int
    {
        if ($this->need_fetch() === null) {
            return false;
        }

        if ($uid === null) {
            return $this->uid;
        }
        return $this->uid === $uid;
    }

    /**
     * 检查文章是否可被指定用户访问
     * 作者可访问所有，非作者仅可访问公开文章
     * @param int|null $uid 访问者ID（null则仅检查公开状态）
     * @return bool 是否可访问
     */
    public function visitable(?int $uid = null): bool
    {
        if ($this->need_fetch() === null) {
            return false;
        }

        if ($uid !== null && $uid === $this->uid) {
            return true;
        }
        return $this->data['public'];
    }

    /**
     * 删除文章
     * 传uid则仅作者可删，不传则直接删除
     * @param int|null $uid 操作用户ID（验证作者身份）
     * @return bool 删除是否成功
     */
    public function delete(?int $uid): bool
    {
        global $connect;
        $query = null;
        if ($uid === null) {
            $query = $connect->prepare("DELETE FROM passage WHERE pid = ?");
            $query->execute([$this->pid]);
        } else {
            $query = $connect->prepare("DELETE FROM passage WHERE pid = ? and uid = ?");
            $query->execute([$this->pid, $uid]);
        }

        if ($query->affected_rows == 0) {
            return false;
        } else {
            return true;
        }
    }

    /**
     * 创建新文章
     * @param array $data 文章数据（需包含content/public/name）
     * @param int $uid 作者ID
     * @return Passage|null 新文章实例（数据验证/插入失败返回null）
     */
    static public function new_passage(array $data, int $uid): Passage|null
    {
        if (!self::verify_data($data)) {
            return null;
        }
        global $connect;
        $prepare = $connect->prepare("insert into passage(uid, content, public, name) VALUES (?, ?, ?, ?)  ");
        if (!$prepare->execute([$uid, $data['content'], $data['public'], $data['name']])) {
            return null;
        }
        $pid = $connect->insert_id;

        return Passage::from_pid($pid)?->load_data($uid, $data);
    }

    /**
     * 通过文章ID创建Passage实例
     * @param int $pid 文章ID
     * @return Passage 文章实例（未加载数据）
     */
    static public function from_pid(int $pid): Passage
    {
        return new Passage($pid);
    }

    /**
     * 通过作者ID获取文章列表
     * @param int $uid 作者ID
     * @param callable|null $raw_callback 可选回调，处理原始行数据
     * @return array|null 文章实例列表（查询失败返回null）
     */
    static public function from_uid(int $uid, ?callable $raw_callback = null): array|null
    {
        global $connect;
        $passage_sql = "SELECT pid, name, content, public, create_time, update_time 
                FROM passage 
                WHERE uid = ? 
                ORDER BY update_time DESC";
        $query = $connect->prepare($passage_sql);
        $query->execute([$uid]);
        $result = $query->get_result();
        $passages = [];
        if (!$result) {
            return null;
        }

        if ($raw_callback !== null) {
            while ($row = $result->fetch_assoc()) {
                $r = call_user_func($raw_callback, $row);
                if ($r !== null) {
                    $passages[] = $r;
                }
            }
        } else {
            while ($row = $result->fetch_assoc()) {
                $passages[] = Passage::from_pid($row['pid'])?->load_data($row["uid"], $row);
            }
        }

        return $passages;
    }

    /**
     * 获取指定用户收藏的公开文章列表
     * @param int $uid 收藏者ID
     * @param callable|null $raw_callback 可选回调，处理原始行数据
     * @return array|null 文章实例列表（查询失败返回null）
     */
    static public function from_stared(int $uid, ?callable $raw_callback = null): array|null
    {
        global $connect;
        $passage_sql = "select passage.* from passage, bookmark 
                    where bookmark.uid = ? and bookmark.pid = passage.pid and passage.public = 1";
        $query = $connect->prepare($passage_sql);
        $query->execute([$uid]);
        $result = $query->get_result();
        $passages = [];
        if (!$result) {
            return null;
        }

        if ($raw_callback !== null) {
            while ($row = $result->fetch_assoc()) {
                $r = call_user_func($raw_callback, $row);
                if ($r !== null) {
                    $passages[] = $r;
                }
            }
        } else {
            while ($row = $result->fetch_assoc()) {
                $passages[] = Passage::from_pid($row['pid'])?->load_data($row["uid"], $row);
            }
        }

        return $passages;
    }

    /**
     * 统计访问量（全局/指定作者）
     * @param int|null $uid 作者ID（null则统计全局）
     * @return int|null 总访问量（查询失败返回null）
     */
    static public function count_visits_statics(?int $uid = null): int|null
    {
        global $connect;
        $prepare = null;
        if ($uid === null) {
            $prepare = $connect->prepare("SELECT sum(passage.visit_count) as visit_count FROM passage");
            $prepare->execute();
        } else {
            $prepare = $connect->prepare("SELECT sum(passage.visit_count) as visit_count FROM passage WHERE uid = ?");
            $prepare->execute([$uid]);
        }
        $result = $prepare->get_result();
        if ($result->num_rows == 0) {
            return null;
        }
        return $result->fetch_assoc()["visit_count"];
    }

    /**
     * 统计收藏数（全局/指定作者）
     * @param int|null $uid 作者ID（null则统计全局）
     * @return int|null 总收藏数（查询失败返回null）
     */
    static public function count_stars_statics(?int $uid = null): ?int
    {
        global $connect;
        $prepare = null;
        if ($uid === null) {
            $prepare = $connect->prepare("SELECT COUNT(*) as star_count FROM bookmark");
            $prepare->execute();
        } else {
            $prepare = $connect->prepare("SELECT COUNT(*) as star_count FROM passage, bookmark 
                              WHERE passage.uid = ? and bookmark.pid = passage.pid");
            $prepare->execute([$uid]);
        }
        $result = $prepare->get_result();
        if ($result->num_rows == 0) {
            return null;
        }
        return $result->fetch_assoc()["star_count"];
    }

    /**
     * 统计文章数量（全局/指定作者）
     * @param int|null $uid 作者ID（null则统计全局）
     * @return int|null 文章总数（查询失败返回null）
     */
    static public function count_passages_statics(?int $uid = null): ?int
    {
        global $connect;
        $prepare = null;
        if ($uid === null) {
            $prepare = $connect->prepare("SELECT COUNT(*) as passage_count FROM passage");
            $prepare->execute();
        } else {
            $prepare = $connect->prepare("SELECT COUNT(*) as passage_count FROM passage WHERE uid = ?");
            $prepare->execute([$uid]);
        }
        $result = $prepare->get_result();
        if ($result->num_rows == 0) {
            return null;
        }
        return $result->fetch_assoc()["passage_count"];
    }

    /**
     * 热门文章推荐（按访问/收藏/时间权重计算）
     * 仅返回公开、指定时间范围内的文章，按热度得分排序
     * @return array|null 推荐文章列表（含热度得分等信息，失败返回null）
     */
    static public function chaos_reco(): ?array
    {
        global $connect;
        $params = [
            "collect_weight" => 0.6,
            "days" => 20,
            "nums" => 15,
            "days_max" => 40
        ];

        $hotPassages = [];

        try {

            $sql = "SELECT 
                    p.pid, 
                    p.uid, 
                    p.name, 
                    p.content, 
                    users.username as author,
                    p.visit_count, 
                    p.create_time, 
                    p.update_time,
                    COUNT(b.pid) AS collect_count,
                    DATEDIFF(NOW(), p.create_time) AS days_diff,
                    -- 时间权重：0~days天=1，days~days_max天线性衰减到0.2
                    CASE 
                        WHEN DATEDIFF(NOW(), p.create_time) <= ? THEN 1.0
                        WHEN DATEDIFF(NOW(), p.create_time) <= ? THEN 1.0 - (DATEDIFF(NOW(), p.create_time) - ?) / (? - ?) * 0.8
                    END AS time_weight,
                    -- 最终热门得分（保留1位小数）
                    ROUND((p.visit_count + COUNT(b.pid) * ?) * 
                        CASE 
                            WHEN DATEDIFF(NOW(), p.create_time) <= ? THEN 1.0
                            WHEN DATEDIFF(NOW(), p.create_time) <= ? THEN 1.0 - (DATEDIFF(NOW(), p.create_time) - ?) / (? - ?) * 0.8
                        END, 1) AS hot_score
                FROM passage p
                INNER JOIN users ON users.id = p.uid
                LEFT JOIN bookmark b ON p.pid = b.pid
                WHERE 
                    p.public = 1 
                    AND p.create_time >= DATE_SUB(NOW(), INTERVAL ? DAY) -- 时间阻断：仅days_max天内
                GROUP BY p.pid
                ORDER BY hot_score DESC
                LIMIT ?";

            $stmt = $connect->prepare($sql);
            if (!$stmt) {
                throw new Exception("预处理失败: " . $connect->error);
            }

            // 4. 构造execute参数数组（顺序与SQL中?完全一致）
            $executeParams = [
                $params['days'],        // SQL第1个?：20天阈值
                $params['days_max'],    // SQL第2个?：40天阈值
                $params['days'],        // SQL第3个?：衰减计算用20天
                $params['days_max'],    // SQL第4个?：衰减计算用40天
                $params['days'],        // SQL第5个?：衰减计算用20天
                $params['collect_weight'], // SQL第6个?：收藏权重0.6（浮点直接传）
                $params['days'],        // SQL第7个?：20天阈值
                $params['days_max'],    // SQL第8个?：40天阈值
                $params['days'],        // SQL第9个?：衰减计算用20天
                $params['days_max'],    // SQL第10个?：衰减计算用40天
                $params['days'],        // SQL第11个?：衰减计算用20天
                $params['days_max'],    // SQL第12个?：时间阻断40天
                $params['nums']         // SQL第13个?：推荐数量15
            ];

            if (!$stmt->execute($executeParams)) {
                throw new Exception("执行失败: " . $stmt->error);
            }

            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $row['create_time'] = date('Y-m-d H:i:s', strtotime($row['create_time']));
                $row['time_weight'] = round((float)$row['time_weight'], 2); // 时间权重保留2位小数
                $hotPassages[] = $row;
            }

            return $hotPassages;

        } catch (Exception $e) {
            return null;
        }
    }
}
