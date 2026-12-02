-- Contenido inicial para visualizar la portada pública.
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO system_10_noticias
(rela_system_06, rela_system_03, system_10_fecha, system_10_hora,
 system_10_volanta, system_10_titulo, system_10_bajada, system_10_texto,
 system_10_seccion, system_10_publicacion, system_10_destacada,
 system_10_posicion, system_10_estado, system_10_checked)
VALUES
(1, 1, '2026-12-02', '09:00:00',
 'Actualidad nacional',
 'Nuevas iniciativas impulsan el desarrollo de las comunidades',
 'Organizaciones locales presentaron proyectos orientados a fortalecer la educación, la producción y la participación ciudadana.',
 '<p>Distintas comunidades del país comenzaron a trabajar en proyectos colaborativos que buscan generar nuevas oportunidades y mejorar la calidad de vida de sus habitantes.</p>',
 'Sociedad', '2026-12-02 09:00:00', 1, 1, 1, 202612020901),
(1, 1, '2026-12-02', '10:00:00',
 'Economía',
 'Emprendedores paraguayos amplían su presencia en mercados regionales',
 'Pequeñas y medianas empresas apuestan por la innovación y la incorporación de herramientas digitales para alcanzar nuevos clientes.',
 '<p>El crecimiento de los emprendimientos nacionales refleja una mayor adopción de tecnología y nuevas estrategias comerciales en diferentes sectores.</p>',
 'Economía', '2026-12-02 10:00:00', 0, 2, 1, 202612021002),
(1, 1, '2026-12-02', '11:00:00',
 'Cultura',
 'El arte y la tradición se encuentran en una celebración abierta',
 'Música, artesanía y gastronomía forman parte de una agenda cultural pensada para reunir a familias y visitantes.',
 '<p>La propuesta cultural reúne expresiones tradicionales y contemporáneas en un espacio de encuentro para artistas, productores y público general.</p>',
 'Cultura', '2026-12-02 11:00:00', 0, 3, 1, 202612021103);
