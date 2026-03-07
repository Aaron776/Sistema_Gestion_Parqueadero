<div class="top-bar">
    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-car"></i>
        </div>
        <div class="brand-text">
            <h1>ParkSmart</h1>
            <p>Gestión Inteligente de Parqueaderos</p>
        </div>
    </div>

    <div class="top-actions">
        <div class="search-container">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Buscar vehículo, espacio...">
        </div>
        <?php
        // 1. Verificamos si el usuario es Admin para mostrar la campana
        if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') {
            require_once __DIR__ . '/../modelos/NotificacionModelo.php';
            $notifModel = new NotificacionModelo();
            // 2. Obtenemos el conteo inicial al cargar la página por PHP
            $unreadCount = $notifModel->contarNoLeidasGlobales();
        ?>
            <!-- Botón de la campana con su contador -->
            <div class="notification-badge" id="notificationBtn">
                <i class="far fa-bell"></i>
                <?php if ($unreadCount > 0): ?>
                    <span class="badge" id="notifCounter"><?php echo $unreadCount; ?></span>
                <?php endif; ?>

                <!-- Menú desplegable que se llena por AJAX -->
                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notif-header">
                        <h4>Notificaciones</h4>
                        <span class="badge" id="dropNotifCounter"><?php echo $unreadCount; ?></span>
                    </div>
                    <div class="notif-list" id="notifList">
                        <!-- El contenido se inyecta por el JavaScript de abajo -->
                        <div class="notif-empty">
                            <i class="fas fa-spinner fa-spin"></i>
                            <p>Cargando...</p>
                        </div>
                    </div>
                    <div class="notif-footer">
                        <a href="#">Ver todas las notificaciones</a>
                    </div>
                </div>
            </div>
        <?php } ?>

        <div class="user-profile">
            <div class="avatar">
                <span><?php echo substr($_SESSION['nombre'], 0, 2); ?></span>
            </div>
            <div class="user-info">
                <div class="name"><?php echo ucwords($_SESSION['nombre']); ?></div>
                <div class="role"><?php echo ucfirst($_SESSION['rol']); ?></div>
            </div>
            <i class="fas fa-chevron-down" style="color: #94a3b8; font-size: 12px;"></i>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Elementos del DOM que vamos a manipular
        const notifBtn = document.getElementById('notificationBtn');
        const notifDropdown = document.getElementById('notificationDropdown');
        const notifList = document.getElementById('notifList');
        const notifCounter = document.getElementById('notifCounter');
        const dropNotifCounter = document.getElementById('dropNotifCounter');

        // Lógica para abrir/cerrar el menú desplegable
        if (notifBtn) {
            notifBtn.addEventListener('click', function(e) {
                e.stopPropagation(); // Evita que el clic cierre el menú inmediatamente
                const isActive = notifDropdown.classList.contains('active');

                // Si se está abriendo, cargamos los datos y marcamos como leídas
                notifDropdown.classList.toggle('active');

                if (!isActive) {
                    loadNotifications(); // Carga la lista
                    markAsRead(); // Notifica al servidor que ya las vimos
                }
            });
        }

        // Cierra el menú si haces clic fuera de él
        document.addEventListener('click', function(e) {
            if (notifDropdown && !notifBtn.contains(e.target)) {
                notifDropdown.classList.remove('active');
            }
        });

        // 1. Carga las notificaciones desde el servidor (AJAX)
        function loadNotifications() {
            fetch('<?php echo $base_url; ?>controladores/NotificacionesControlador.php?accion=listar')
                .then(response => {
                    if (!response.ok) throw new Error('Error en el servidor');
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'success') {
                        renderNotifications(data.data); // Muestra los datos en pantalla
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    notifList.innerHTML = `<div class="notif-empty"><p>Error al cargar</p></div>`;
                });
        }

        // 2. Avisa al servidor que reinicie el contador a cero
        function markAsRead() {
            // Solo lo hacemos si el contador actual tiene algo (es decir, hay algo nuevo)
            if (notifCounter && notifCounter.textContent !== '0') {
                fetch('<?php echo $base_url; ?>controladores/NotificacionesControlador.php?accion=marcar_leidas')
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            // Cambiamos el estilo visual del contador para esconderlo
                            if (notifCounter) notifCounter.style.display = 'none';
                            if (dropNotifCounter) dropNotifCounter.textContent = '0';
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        }

        // 3. Genera el código HTML para cada notificación recibida
        function renderNotifications(notifs) {
            if (!notifs || notifs.length === 0) {
                notifList.innerHTML = `
                <div class="notif-empty">
                    <i class="far fa-bell-slash"></i>
                    <p>No tienes notificaciones</p>
                </div>
            `;
                return;
            }

            // Mapeamos el array de datos PHP transformado a JSON
            notifList.innerHTML = notifs.map(n => {
                // Seleccionamos un icono según el tipo de alerta
                let icon = 'fa-info-circle';
                if (n.tipo === 'alerta') icon = 'fa-exclamation-triangle';
                if (n.tipo === 'exito') icon = 'fa-check-circle';
                if (n.tipo === 'error') icon = 'fa-times-circle';

                return `
                <a href="#" class="notif-item ${n.leida === 'No' ? 'unread' : ''}">
                    <div class="notif-icon ${n.tipo}">
                        <i class="fas ${icon}"></i>
                    </div>
                    <div class="notif-content">
                        <div class="notif-title">${n.titulo}</div>
                        <div class="notif-msg">${n.mensaje}</div>
                        <div class="notif-time">${formatDate(n.fecha_creacion)}</div>
                    </div>
                </a>
            `;
            }).join(''); // Unimos todos los elementos en un solo bloque de texto HTML
        }

        // Función para formatear la fecha a algo legible
        function formatDate(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr.replace(' ', 'T'));
            if (isNaN(date)) return dateStr;
            return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
        }
    });
</script>