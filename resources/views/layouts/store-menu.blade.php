<script>
    const menuButton = document.querySelector('.mobile-menu');
    const navigation = document.getElementById('store-navigation');
    menuButton.addEventListener('click', () => {
        const open = navigation.classList.toggle('mobile-open');
        menuButton.setAttribute('aria-expanded', String(open));
    });
</script>
