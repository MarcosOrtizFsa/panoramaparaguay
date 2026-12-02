-- Corrige datos demostrativos importados originalmente con la página de
-- códigos de la consola de Windows en lugar de UTF-8.
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

UPDATE system_10_noticias
SET system_10_volanta = 'Actualidad nacional',
    system_10_titulo = 'Nuevas iniciativas impulsan el desarrollo de las comunidades',
    system_10_bajada = 'Organizaciones locales presentaron proyectos orientados a fortalecer la educación, la producción y la participación ciudadana.',
    system_10_texto = '<p>Distintas comunidades del país comenzaron a trabajar en proyectos colaborativos que buscan generar nuevas oportunidades y mejorar la calidad de vida de sus habitantes.</p>',
    system_10_seccion = 'Sociedad'
WHERE system_10_checked = 202612020901;

UPDATE system_10_noticias
SET system_10_volanta = 'Economía',
    system_10_titulo = 'Emprendedores paraguayos amplían su presencia en mercados regionales',
    system_10_bajada = 'Pequeñas y medianas empresas apuestan por la innovación y la incorporación de herramientas digitales para alcanzar nuevos clientes.',
    system_10_texto = '<p>El crecimiento de los emprendimientos nacionales refleja una mayor adopción de tecnología y nuevas estrategias comerciales en diferentes sectores.</p>',
    system_10_seccion = 'Economía'
WHERE system_10_checked = 202612021002;

UPDATE system_10_noticias
SET system_10_volanta = 'Cultura',
    system_10_titulo = 'El arte y la tradición se encuentran en una celebración abierta',
    system_10_bajada = 'Música, artesanía y gastronomía forman parte de una agenda cultural pensada para reunir a familias y visitantes.',
    system_10_texto = '<p>La propuesta cultural reúne expresiones tradicionales y contemporáneas en un espacio de encuentro para artistas, productores y público general.</p>',
    system_10_seccion = 'Cultura'
WHERE system_10_checked = 202612021103;
