<?php
/**
 * Footer template
 *
 * Внешний вид — Tolstenko-marketing; данные и функционал — текущий проект.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'modules/footer' );
get_template_part( 'modules/modal/modal' );
get_template_part( 'modules/modal/timed-modal' );
get_template_part( 'modules/video-bubble/video-bubble' );
?>

</div><!-- /.wrapper -->

<?php wp_footer(); ?>

<!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js', 'ym');

    ym(90113389, 'init', {webvisor:true, clickmap:true, referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/90113389" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->

</body>
</html>
