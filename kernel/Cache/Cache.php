<?php
declare(strict_types=1);

namespace Kernel\Cache;

use Kernel\Component\Singleton;
use Kernel\Util\Process;
use Swoole\Table;

class Cache
{
    use Singleton;

    /**
     * @var Table|null
     */
    private ?Table $table = null;

    /**
     * @return float
     */
    public function initialize(): float
    {
        if ($this->table !== null) {
            return (float)number_format($this->table->memorySize / 1024 / 1024, 2);
        }

        try {
            $cpuNum = Process::cpuNum();
            $this->table = new Table(4096 * max(1, $cpuNum));
            $this->table->column('data', Table::TYPE_STRING, 256);
            $this->table->create();
            return (float)number_format($this->table->memorySize / 1024 / 1024, 2);
        } catch (\Throwable $e) {
            // FPM 环境可能没有 Swoole Table，忽略即可
            $this->table = null;
            return 0;
        }
    }

    /**
     * 确保 table 可用（FPM 下可能不可用）
     */
    private function ready(): bool
    {
        if ($this->table !== null) {
            return true;
        }
        // 尝试初始化一次
        try {
            $this->initialize();
        } catch (\Throwable $e) {
            $this->table = null;
        }
        return $this->table !== null;
    }

    /**
     * @param string $key
     * @param mixed $data
     * @return void
     */
    public function set(string $key, mixed $data): void
    {
        if (!$this->ready()) {
            return;
        }
        $this->table->set($key, ["data" => serialize($data)]);
    }

    /**
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool
    {
        if (!$this->ready()) {
            return false;
        }
        return $this->table->exists($key);
    }

    /**
     * @param string $key
     * @return mixed
     */
    public function get(string $key): mixed
    {
        if (!$this->has($key)) {
            return null;
        }
        return unserialize($this->table->get($key, "data"));
    }

    /**
     * @param string $key
     * @return bool
     */
    public function del(string $key): bool
    {
        if (!$this->ready()) {
            return false;
        }
        return $this->table->del($key);
    }

    /**
     * @return int
     */
    public function getSize(): int
    {
        if (!$this->ready()) {
            return 0;
        }
        return $this->table->getSize();
    }

    /**
     * @return int
     */
    public function getCount(): int
    {
        if (!$this->ready()) {
            return 0;
        }
        return $this->table->count();
    }

    /**
     * @return int
     */
    public function getMemorySize(): int
    {
        if (!$this->ready()) {
            return 0;
        }
        return $this->table->getMemorySize();
    }

    /**
     * @param string $keywords
     * @return array
     */
    public function search(string $keywords): array
    {
        if (!$this->ready()) {
            return [];
        }
        $data = [];
        foreach ($this->table as $key => $value) {
            if (str_contains($key, $keywords)) {
                $data[$key] = unserialize($value['data']);
            }
        }
        return $data;
    }
}