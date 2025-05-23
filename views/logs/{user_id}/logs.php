<p>
    <span class="bold">
        การเปลี่ยนแปลงข้อมูลบัญชีผู้ดูแลระบบ
    </span>
</p>
<ul>
    <?php foreach ($oldData as $key => $oldValue): ?>
        <?php if (isset($newData[$key]) && $newData[$key] !== $oldValue): ?>
            <li>
                <?php
                $keyLabels = [
                    'title' => 'คำนำหน้า',
                    'firstname' => 'ชื่อ',
                    'lastname' => 'นามสกุล',
                    'email' => 'อีเมล',
                    'urole' => 'ระดับผู้ใช้'
                ];

                $label = $keyLabels[$key] ?? ucfirst($key);

                if ($key === 'urole') {
                    $oldDisplay = intval($oldValue) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                    $newDisplay = intval($newData[$key]) === 1 ? 'ผู้ดูแลขั้นสูง' : 'ผู้ดูแลทั่วไป';
                    echo "{$label}: \"{$oldDisplay}\" → \"{$newDisplay}\"";
                } else {
                    echo "{$label}: \"" . htmlspecialchars($oldValue) . "\" → \"" . htmlspecialchars($newData[$key]) . "\"";
                }
                ?>
            </li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>