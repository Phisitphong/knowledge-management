<div class="manageUser-header">
    <div class="breadcumb">
        <a href="javascript:history.back()" class="breadcumb-arrow">
            <i class="fas fa-arrow-left"></i>
        </a>

        <?php if (isset($_SESSION['adminLogin'])): ?>
            <a href="<?= BASE_URL; ?>/dashboard" class="breadcumb-separator">
                <?= htmlspecialchars($breadcrumbData['breadcrumbMain'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php else: ?>
            <a href="<?= BASE_URL; ?>/" class="breadcumb-separator">
                <?= htmlspecialchars($breadcrumbData['breadcrumbMain'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php endif; ?>

        <?php if (empty($breadcrumbData['breadcrumbPaths'])): ?>
            <span class="breadcumb-link bold">
                <?= htmlspecialchars($breadcrumbData['currentTitle'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
        <?php endif; ?>

        <?php if (!empty($breadcrumbData['breadcrumbPaths'])): ?> > <?php endif; ?>


        <?php
        $total = count($breadcrumbData['breadcrumbPaths']);
        $i = 0;
        foreach ($breadcrumbData['breadcrumbPaths'] as $url => $title):
            $i++;
            if ($i === $total):
                ?>
                <a href="" class="breadcumb-link bold">
                    <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL . $url; ?>" class="breadcumb-separator">
                    <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
                </a>
                <?php if ($i < $total): ?> > <?php endif; ?>
                <?php
            endif;
        endforeach;
        ?>

    </div>
</div>

<!-- <div class="breadcumb">
   <a href="<?= $breadcrumbData['breadcrumbMainUrl'] ?>" class="breadcumb-separator">
        <?= htmlspecialchars($breadcrumbData['breadcrumbMain'], ENT_QUOTES, 'UTF-8'); ?>
    </a>

    <?php if (!empty($breadcrumbData['breadcrumbPaths'])): ?>
        &nbsp;>&nbsp;
        <?php
        $total = count($breadcrumbData['breadcrumbPaths']);
        $i = 0;
        foreach ($breadcrumbData['breadcrumbPaths'] as $url => $title):
            $i++;
            if ($i === $total):
                ?>
                <a href="" class="breadcumb-link bold">
                    <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
                </a>
            <?php else: ?>
                <a href="<?= $url ?>" class="breadcumb-separator">
                    <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
                </a> &nbsp;>&nbsp;
                <?php
            endif;
        endforeach;
        ?>
    <?php endif; ?>

    <?php if (!empty($breadcrumbData['currentTitle'])): ?>
        &nbsp;>&nbsp;
        <span class="breadcumb-link bold">
            <?= htmlspecialchars($breadcrumbData['currentTitle'], ENT_QUOTES, 'UTF-8'); ?>
        </span>
    <?php endif; ?>
</div> -->