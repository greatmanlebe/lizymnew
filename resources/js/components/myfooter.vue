<template>
  <footer class="footer">
    <div class="container">

      <div class="footer-grid">

        <!-- Brand + Description -->
        <div>
          <h4>{{ $t('footer.brand') }}</h4>
          <p>{{ $t('footer.description') }}</p>
        </div>

        <!-- Social Links -->
        <div>
          <h4>{{ $t('footer.follow_us') }}</h4>
          <ul>
            <li><a href="https://www.facebook.com/share/18D9waWSrZ/">{{ $t('footer.facebook') }}</a></li>
            <!--<li><a href="#">{{ $t('footer.instagram') }}</a></li>
            <li><a href="#">{{ $t('footer.twitter') }}</a></li>-->
           <li><a href="mailto:greatzcodes@inbox.ru">Greatzcodes@inbox.ru</a></li>
          </ul>
        </div>

      </div>

      <div class="footer-bottom">
        <p>{{ $t('footer.rights') }}</p>
      </div>

    </div>
  </footer>
</template>