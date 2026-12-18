<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$navigation = [
    [
        'label'    => 'Projetos',
        'href'     => '#projects',
        'icon'     => 'pi pi-briefcase',
        'external' => false,
    ],
    [
        'label'    => 'Stack',
        'href'     => '#toolkit',
        'icon'     => 'pi pi-code',
        'external' => false,
    ],
    [
        'label'    => 'LinkedIn',
        'href'     => 'https://www.linkedin.com/in/lucas-oliveira-ladislau/',
        'icon'     => 'pi pi-linkedin',
        'external' => true,
    ],
    [
        'label'    => 'GitHub',
        'href'     => 'https://github.com/LucsRafa',
        'icon'     => 'pi pi-github',
        'external' => true,
    ],
    [
        'label'      => 'Email',
        'href'       => 'mailto:Lucasrafaladislau@gmail.com',
        'icon'       => 'pi pi-envelope',
        'external'   => true,
        'removable'  => true,
        'removeIcon' => 'pi pi-send',
    ],
];

$hero = [
    'greeting'    => 'Olá, eu sou',
    'title'       => 'Lucas Ladislau',
    'role'        => 'Desenvolvedor PHP full stack',
    'description' => [
        'Sou desenvolvedor PHP com sólidos conhecimentos em HTML, CSS e experiência em Java e Python. Hoje trabalho na sustentação de sistemas do Porto, garantindo a evolução contínua das soluções.',
        'Gosto de unir boas práticas de back-end com interfaces intuitivas, sempre buscando entregas estáveis e foco na experiência do usuário. No front, uso Vue.js, Tailwind CSS e PrimeVue.',
    ],
    'activities'  => [
        'Criação de APIs em Laravel e front-end em Vue.js',
        'Desenvolvimento e manutenção de aplicações PHP e Laravel',
        'Serviços e integrações com Node.js',
        'Ambientes com XAMPP e Docker',
        'Modelagem e consultas em MySQL',
        'Controle de versão e CI/CD com GitLab',
        'Análise de dados com DBeaver',
    ],
    'social'      => [
        [
            'label' => 'LinkedIn',
            'href'  => 'https://www.linkedin.com/in/lucas-oliveira-ladislau/',
            'icon'  => 'pi pi-linkedin'
        ],
        [
            'label' => 'GitHub',
            'href'  => 'https://github.com/LucsRafa',
            'icon'  => 'pi pi-github'
        ],
        [
            'label' => 'Email',
            'href'  => 'mailto:Lucasrafaladislau@gmail.com',
            'icon'  => 'pi pi-envelope'
        ],
    ],
    'avatar'      => [
        'src' => '/images/1742524925532.jpg',
        'alt' => 'Foto de Lucas Ladislau'
    ],
];

$projects = [
    [
        'id'          => 'tjldisplay',
        'size'        => 'wide',
        'hue'         => '#0891b2',
        'cover'       => 'nfc',
        'title'       => 'TJLDisplay',
        'status'      => 'Em produção',
        'meta'        => '2026',
        'description' => 'Landing de vendas e painel do revendedor de placas de acrílico com NFC e QR Code dinâmico. A placa grava uma URL fixa e o revendedor troca o destino quando quiser, sem regravar.',
        'facts'       => [
            'Redirecionamento 302 com métricas que separam toque NFC de leitura de QR',
            'Bio Link público com botões de WhatsApp, Pix, Instagram e avaliação',
            'Cardápio digital montado no painel, com categorias, fotos e esgotado',
            'Cache por versão, para a alteração aparecer na primeira requisição',
        ],
        'tags'        => ['Next.js 16', 'TypeScript', 'SQLite', 'JWT em cookie', 'Vitest'],
        'links'       => [
            ['label' => 'Ver no ar', 'href' => 'https://tjldisplay.com.br/', 'kind' => 'external'],
            ['label' => 'Repositório privado', 'kind' => 'private'],
        ],
    ],
    [
        'id'          => 'solicitaai',
        'size'        => 'narrow',
        'hue'         => '#7c6cf0',
        'cover'       => 'flow',
        'title'       => 'SolicitaAI',
        'status'      => 'Full stack',
        'meta'        => '2026',
        'description' => 'Gestão de solicitações corporativas com fluxo de aprovação em cinco etapas, três perfis de acesso e histórico de cada ação.',
        'facts'       => ['Login JWT e permissões por perfil', 'Anexos com remoção lógica', 'Dashboard por status e por mês'],
        'tags'        => ['Java 21', 'Spring Boot', 'React', 'TypeScript', 'PostgreSQL', 'Docker'],
        'links'       => [['label' => 'Repositório', 'href' => 'https://github.com/LucsRafa/SolicitaAI', 'kind' => 'github']],
    ],
    [
        'id'          => 'movic',
        'size'        => 'narrow',
        'hue'         => '#16a37a',
        'cover'       => 'bars',
        'title'       => 'MOVIC',
        'status'      => 'Monorepo',
        'meta'        => '2026',
        'description' => 'Aplicativo para o personal acompanhar os treinos dos alunos. API em Laravel 11 documentada em Swagger e frontend em Vue 3.',
        'facts'       => ['Autenticação com Sanctum', 'Ambiente local com Docker Compose, Nginx e Mailpit', 'Swagger UI com tema escuro próprio'],
        'tags'        => ['Laravel 11', 'Vue 3', 'Pinia', 'MySQL', 'Redis', 'Tailwind'],
        'links'       => [['label' => 'Repositório', 'href' => 'https://github.com/LucsRafa/MOVIC', 'kind' => 'github']],
    ],
];

$experience = [
    [
        'title' => 'Integra Porto',
        'when'  => 'Em produção',
        'description' => 'Plataforma corporativa para o Porto de Santos, que moderniza integrações, unifica dados operacionais em tempo real e entrega painéis estratégicos para as equipes internas.',
        'tags'  => ['PHP', 'Laravel', 'Vue', 'Tailwind'],
        'links' => [['label' => 'Produção', 'href' => 'https://integra.portodesantos.com.br/', 'kind' => 'external']],
    ],
    [
        'title' => 'Portal do Cliente e Fornecedor',
        'when'  => 'No ar',
        'description' => 'Manutenção evolutiva do portal: garantir o funcionamento das tecnologias existentes e entregar funcionalidades novas para clientes e fornecedores.',
        'tags'  => ['PHP', 'Laravel', 'Vue', 'Bootstrap', 'JavaScript'],
        'links' => [['label' => 'Produção', 'href' => 'https://portaldocliente.portodesantos.com.br/login', 'kind' => 'external']],
    ],
    [
        'title' => 'Clima-Alertas',
        'when'  => '2025 · Código aberto',
        'description' => 'API REST em Laravel com cadastro de cidades e favoritos, clima via OpenWeather, histórico em weather_logs e alertas por e-mail e Telegram, com Jobs e Scheduler.',
        'tags'  => ['Laravel', 'Sanctum', 'MySQL', 'Redis', 'Docker'],
        'links' => [['label' => 'Repositório', 'href' => 'https://github.com/LucsRafa/clima-alertas', 'kind' => 'github']],
    ],
    [
        'title' => 'Speaker Converter',
        'when'  => '2024 · TCC',
        'description' => 'Aplicação do meu TCC que converte textos e imagens em áudio, para dar acessibilidade a pessoas com deficiência visual.',
        'tags'  => ['Python', 'Django', 'HTML', 'CSS', 'JavaScript'],
        'links' => [['label' => 'Repositório', 'href' => 'https://github.com/LucsRafa/SpeakerConverter', 'kind' => 'github']],
    ],
];

$skills = [
    ['title' => 'Back-end e APIs', 'description' => 'APIs REST com autenticação, regras de negócio e integrações entre sistemas.', 'items' => ['PHP', 'Laravel', 'Java 21', 'Spring Boot', 'Spring Security', 'JPA', 'Node.js', 'Python', 'Django', 'REST', 'OpenAPI / Swagger', 'JWT', 'Sanctum']],
    ['title' => 'Front-end', 'description' => 'Interfaces responsivas, acessíveis e componentizadas.', 'items' => ['Vue 3', 'Pinia', 'PrimeVue', 'React', 'TypeScript', 'Next.js', 'JavaScript', 'Tailwind CSS', 'Vite', 'HTML5', 'CSS3']],
    ['title' => 'Bancos de dados', 'description' => 'Modelagem, migrations versionadas, consultas e cache.', 'items' => ['MySQL', 'PostgreSQL', 'SQLite', 'Redis', 'Flyway', 'DBeaver']],
    ['title' => 'Infraestrutura, testes e entrega', 'description' => 'Ambientes padronizados, pipelines e testes automatizados.', 'items' => ['Docker', 'Docker Compose', 'Nginx', 'Git', 'GitLab CI/CD', 'JUnit', 'Mockito', 'Vitest', 'XAMPP']],
];

$technologies = [
    [
        'label'       => 'PHP & Laravel',
        'value'       => 26,
        'icon'        => 'pi pi-code',
        'color'       => '#0ea5e9',
        'description' => 'Desenvolvimento de APIs, microsserviços e integrações de alto impacto.',
    ],
    [
        'label'       => 'Vue & PrimeVue',
        'value'       => 18,
        'icon'        => 'pi pi-desktop',
        'color'       => '#22d3ee',
        'description' => 'Interfaces reativas, layouts componentizados e animações com PrimeVue.',
    ],
    [
        'label'       => 'JavaScript & Node.js',
        'value'       => 14,
        'icon'        => 'pi pi-server',
        'color'       => '#8b5cf6',
        'description' => 'Integrações assíncronas, filas e serviços em tempo real.',
    ],
    [
        'label'       => 'HTML & CSS',
        'value'       => 16,
        'icon'        => 'pi pi-globe',
        'color'       => '#10b981',
        'description' => 'Interfaces responsivas e acessíveis com foco em usabilidade.',
    ],
    [
        'label'       => 'Python & Django',
        'value'       => 12,
        'icon'        => 'pi pi-bolt',
        'color'       => '#f97316',
        'description' => 'Automatização de processos e prototipação rápida.',
    ],
    [
        'label'       => 'Docker',
        'value'       => 10,
        'icon'        => 'pi pi-box',
        'color'       => '#38bdf8',
        'description' => 'Empacotamento de serviços e padronização de ambientes.',
    ],
    [
        'label'       => 'MySQL',
        'value'       => 10,
        'icon'        => 'pi pi-database',
        'color'       => '#facc15',
        'description' => 'Modelagem, consultas otimizadas e relatórios.',
    ],
];

$response = [
    'header'        => [
        'logo'       => 'Lucas Ladislau',
        'navigation' => $navigation,
    ],
    'hero'          => $hero,
    'projects'      => $projects,
    'experience'    => $experience,
    'skills'        => $skills,
    'technologies'  => $technologies,
    'footer'        => [
        'text'  => sprintf('© %s Lucas Ladislau', date('Y')),
        'email' => 'Lucasrafaladislau@gmail.com',
    ],
];

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
