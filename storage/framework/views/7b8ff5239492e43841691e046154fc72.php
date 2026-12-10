<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supermercado | Productos</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #17241d;
            background: #f3f6f1;
        }

        * { box-sizing: border-box; }
        body { margin: 0; }
        .hero { padding: 3.5rem max(1.25rem, calc((100% - 1100px) / 2)); background: #123d2b; color: white; }
        .eyebrow { color: #b6e4c4; font-size: .8rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
        h1 { margin: .65rem 0 .4rem; font-size: clamp(2rem, 5vw, 3.5rem); letter-spacing: -.04em; }
        .hero p { margin: 0; color: #d7e9dc; }
        main { width: min(1100px, calc(100% - 2.5rem)); margin: 2rem auto 3rem; }
        .section-heading { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; }
        .section-heading h2 { margin: 0; font-size: 1.35rem; }
        .section-heading span { color: #5c6e62; font-size: .95rem; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr)); gap: 1rem; }
        .product-card { padding: 1.25rem; border: 1px solid #e0e8df; border-radius: 1rem; background: white; box-shadow: 0 8px 24px rgb(23 36 29 / 5%); }
        .product-section { display: inline-block; padding: .3rem .6rem; border-radius: 999px; background: #e8f4e9; color: #24633b; font-size: .8rem; font-weight: 650; }
        .product-card h3 { margin: 1rem 0 .45rem; font-size: 1.15rem; }
        .price { margin: 0 0 1rem; color: #1d7040; font-size: 1.6rem; font-weight: 750; }
        .details { display: grid; gap: .45rem; color: #526258; font-size: .9rem; }
        .details p { display: flex; justify-content: space-between; gap: 1rem; margin: 0; }
        .details strong { color: #24352a; }
        .empty { grid-column: 1 / -1; padding: 2rem; border-radius: 1rem; background: white; text-align: center; }
        footer { padding: 1.25rem; border-top: 1px solid #e0e8df; color: #5c6e62; text-align: center; font-size: .9rem; }
        footer a { margin-left: .5rem; color: #24633b; font-weight: 650; }

        @media (max-width: 520px) {
            .hero { padding-top: 2.5rem; padding-bottom: 2.5rem; }
            .section-heading { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="hero">
        <span class="eyebrow">Fresco y cerca de ti</span>
        <h1>Supermercado</h1>
        <p>Consulta nuestro inventario y encuentra lo que necesitas.</p>
    </header>

    <main>
        <div class="section-heading">
            <h2>Productos</h2>
            <span><?php echo e($productos->count()); ?> productos disponibles</span>
        </div>

        <section class="product-grid" aria-label="Catálogo de productos">
            <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="product-card">
                    <span class="product-section"><?php echo e($producto->seccion); ?></span>
                    <h3><?php echo e($producto->nombre); ?></h3>
                    <p class="price"><?php echo e(number_format((float) $producto->precio, 2, ',', '.')); ?> €</p>
                    <div class="details">
                        <p><strong>Stock</strong><span><?php echo e($producto->stock); ?> unidades</span></p>
                        <p>
                            <strong>Caducidad</strong>
                            <span><?php echo e($producto->fecha_caducidad?->format('d/m/Y') ?? 'No aplica'); ?></span>
                        </p>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="empty">Todavía no hay productos en el inventario.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        Inventario de supermercado · <a href="<?php echo e(url('/nivel1/productos')); ?>">Consultar API JSON</a>
    </footer>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\supermercado\resources\views/productos/index.blade.php ENDPATH**/ ?>