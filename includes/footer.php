    </main>
    
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php echo SITE_NAME; ?></h3>
                    <p>Tu tienda online de confianza con los mejores productos y precios competitivos.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Enlaces Rápidos</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/index.php">Inicio</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/products.php">Productos</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/about.php">Nosotros</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact.php">Contacto</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Mi Cuenta</h4>
                    <ul>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="<?php echo SITE_URL; ?>/profile.php">Mi Perfil</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/orders.php">Mis Pedidos</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/logout.php">Cerrar Sesión</a></li>
                        <?php else: ?>
                            <li><a href="<?php echo SITE_URL; ?>/login.php">Iniciar Sesión</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/register.php">Registrarse</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Información</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/privacy.php">Política de Privacidad</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/terms.php">Términos y Condiciones</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shipping.php">Envíos</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/returns.php">Devoluciones</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contacto</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-envelope"></i> <?php echo ADMIN_EMAIL; ?></p>
                        <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                        <p><i class="fas fa-map-marker-alt"></i> Ciudad, País</p>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
