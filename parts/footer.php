<?php
# @Author: Waris Agung Widodo <user>
# @Date:   2018-01-23T11:26:05+07:00
# @Email:  ido.alit@gmail.com
# @Filename: footer.php
# @Last modified by:   user
# @Last modified time: 2018-01-23T11:26:47+07:00
?>


<footer class="ph-footer">
    <div class="container">
        <div class="ph-garis" aria-hidden="true"></div>
        <div class="ph-footer-isi">
            <a class="ph-judul ph-footer-nama" href="index.php"><?php echo htmlspecialchars(mb_strtoupper($sysconf['library_name'])); ?></a>
            <nav aria-label="Tautan footer">
                <ul class="ph-footer-menu">
                    <li><a href="index.php?p=libinfo">Informasi</a></li>
                    <li><a href="index.php?p=services">Layanan</a></li>
                    <li><a href="index.php?p=librarian">Pustakawan</a></li>
                    <li><a href="index.php?p=member">Area Anggota</a></li>
                </ul>
            </nav>
        </div>
        <div class="ph-footer-bawah">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($sysconf['library_name']); ?></p>
            <p>Didukung oleh SLiMS</p>
        </div>
    </div>
</footer>

<?php if ($sysconf['chat_system']['enabled'] && $sysconf['chat_system']['opac']) : ?>
    <div id="show-pchat2" style="position: fixed; bottom: 16px; right: 16px" class="shadow rounded">
        <button title="Obrolan" class="btn btn-primary"><i class="fas fa-comments mr-2" aria-hidden="true"></i>Obrolan</button>
    </div>
<?php endif; ?>

<?php
// Chat Engine
include LIB . "contents/chat.php"; ?>

<!-- // Load modal -->
<?php include "_modal_topic.php"; ?>
<?php include "_modal_advanced.php"; ?>
<?php include "_modal_social_media.php"; ?>

<!-- // Load highlight -->
<script src="<?= JWB; ?>highlight.js"></script>
<?php if(isset($engine) && $searchableInJsArray = $this->generateKeywords($engine->searchable_fields)) : ?>
<script>
  $('.card-body > *').highlight(<?= $searchableInJsArray ?>);
</script>
<?php endif; ?>

<!-- // load our vue app.js -->
<script src="<?php echo assets(v('js/app.js')); ?>"></script>
<script src="<?php echo assets(v('js/app_jquery.js')); ?>"></script>
<?php include __DIR__ . "/../assets/js/vegas.js.php"; ?>
<?php if ($sysconf['chat_system']['enabled'] && $sysconf['chat_system']['opac']) : ?>
    <script>
        $('#show-pchat').click(() => {
            $('.s-chat').hide()
            $('#show-pchat2').show()
        })
        $('#show-pchat2').click(() => {
            $('.s-chat').show(300, () => {
                $('#show-pchat2').hide()
            })
        })
    </script>
<?php endif; ?>
</body>
</html>
