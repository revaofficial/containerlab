<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Користувачі (1 адмін + 3 учасники)
        $admin = User::create([
            'name' => 'Адміністратор ContainerLab',
            'email' => 'admin@containerlab.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $users = collect([
            [
                'name' => 'Олександр Коваленко',
                'email' => 'user1@containerlab.test',
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
            [
                'name' => 'Марія Шевченко',
                'email' => 'user2@containerlab.test',
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
            [
                'name' => 'Дмитро Бондаренко',
                'email' => 'user3@containerlab.test',
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
        ])->map(fn ($data) => User::create($data));

        // 2. Категорії (4 напрямки)
        $categories = collect([
            ['name' => 'Docker та контейнеризація', 'slug' => 'docker'],
            ['name' => 'Kubernetes та оркестрація', 'slug' => 'kubernetes'],
            ['name' => 'CI/CD та автоматизація', 'slug' => 'ci-cd'],
            ['name' => 'Безпека та моніторинг', 'slug' => 'security-monitoring'],
        ])->mapWithKeys(function ($data) {
            $category = Category::create($data);
            return [$data['slug'] => $category->id];
        });

        // 3. Воркшопи та інтенсиви (20 записів зі спікерами)
        $itemsData = [
            [
                'category_id' => $categories['docker'],
                'speaker_name' => 'Свиталина Фоксанець',
                'speaker_image' => 'foksanets.jpg',
                'title' => 'Docker з нуля: перші контейнери та Dockerfile',
                'description' => 'Практичний інтенсив зі створення власних образів, роботи з шарами, томами (volumes) та мережами Docker.',
                'starts_at' => now()->addDays(3)->setTime(10, 0),
                'ends_at' => now()->addDays(3)->setTime(13, 0),
                'capacity' => 20,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['docker'],
                'speaker_name' => 'Дальматовський Дмитро',
                'speaker_image' => 'dalmatovskyi.jpg',
                'title' => 'Docker Compose для багатосервісних додатків',
                'description' => 'Налаштування зв’язки PHP + Nginx + MySQL + Redis в одному файлі compose.yaml для локальної розробки.',
                'starts_at' => now()->addDays(5)->setTime(18, 0),
                'ends_at' => now()->addDays(5)->setTime(21, 0),
                'capacity' => 15,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['docker'],
                'speaker_name' => 'Мустенко Алберт',
                'speaker_image' => 'mustenko.jpg',
                'title' => 'Оптимізація Docker-образів та Multi-stage builds',
                'description' => 'Як зменшити розмір образів у 10 разів, прискорити збірку за допомогою BuildKit та уникнути зайвих залежностей.',
                'starts_at' => now()->addDays(8)->setTime(14, 0),
                'ends_at' => now()->addDays(8)->setTime(17, 0),
                'capacity' => 12,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['docker'],
                'speaker_name' => 'Тем’яненко Бодя',
                'speaker_image' => 'temianenko.jpg',
                'title' => 'Мережі в Docker: Bridge, Overlay та безпечна ізоляція',
                'description' => 'Розбір мережевих драйверів Docker, налаштування внутрішнього DNS та захищеної взаємодії між контейнерами.',
                'starts_at' => now()->addDays(7)->setTime(18, 0),
                'ends_at' => now()->addDays(7)->setTime(20, 30),
                'capacity' => 18,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['kubernetes'],
                'speaker_name' => 'Дальматовський Дмитро',
                'speaker_image' => 'dalmatovskyi.jpg',
                'title' => 'Основи Kubernetes: Pods, Deployments, Services',
                'description' => 'Розгортання першого кластера в Minikube, написання YAML-маніфестів та налаштування балансування навантаження.',
                'starts_at' => now()->addDays(10)->setTime(10, 0),
                'ends_at' => now()->addDays(10)->setTime(14, 0),
                'capacity' => 25,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['kubernetes'],
                'speaker_name' => 'Ланерина Оперрей',
                'speaker_image' => 'operrei.jpg',
                'title' => 'Helm Charts: пакетний менеджер для Kubernetes',
                'description' => 'Створення власних Helm-чартів, шаблонізація конфігурацій та керування релізами в різних середовищах.',
                'starts_at' => now()->addDays(12)->setTime(18, 30),
                'ends_at' => now()->addDays(12)->setTime(21, 0),
                'capacity' => 18,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['kubernetes'],
                'speaker_name' => 'Мустенко Алберт',
                'speaker_image' => 'mustenko.jpg',
                'title' => 'Ingress Controller та маршрутизація трафіку в K8s',
                'description' => 'Налаштування NGINX Ingress, автоматичне отримання TLS-сертифікатів через cert-manager та балансування.',
                'starts_at' => now()->addDays(15)->setTime(11, 0),
                'ends_at' => now()->addDays(15)->setTime(14, 0),
                'capacity' => 16,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['kubernetes'],
                'speaker_name' => 'Свиталина Фоксанець',
                'speaker_image' => 'foksanets.jpg',
                'title' => 'StatefulSets та збереження даних у Kubernetes',
                'description' => 'Робота з PersistentVolumes, StorageClasses та розгортання баз даних усередині кластера.',
                'starts_at' => now()->addDays(18)->setTime(15, 0),
                'ends_at' => now()->addDays(18)->setTime(18, 0),
                'capacity' => 10,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['kubernetes'],
                'speaker_name' => 'Едґар Крупітсон',
                'speaker_image' => 'crupitsa.jpg',
                'title' => 'Автоскейлінг та відмовостійкість у Kubernetes (HPA / VPA)',
                'description' => 'Налаштування Horizontal Pod Autoscaler, Liveness/Readiness проб та стратегій оновлення без простою.',
                'starts_at' => now()->addDays(13)->setTime(17, 0),
                'ends_at' => now()->addDays(13)->setTime(19, 30),
                'capacity' => 20,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['ci-cd'],
                'speaker_name' => 'Ланерина Оперрей',
                'speaker_image' => 'operrei.jpg',
                'title' => 'GitHub Actions + Docker: автоматичний деплой',
                'description' => 'Побудова CI/CD пайплайну: автоматичне тестування, збірка образу, публікація в GHCR та оновлення сервера.',
                'starts_at' => now()->addDays(6)->setTime(17, 0),
                'ends_at' => now()->addDays(6)->setTime(20, 0),
                'capacity' => 20,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['ci-cd'],
                'speaker_name' => 'Свиталина Фоксанець',
                'speaker_image' => 'foksanets.jpg',
                'title' => 'GitOps на практиці з ArgoCD',
                'description' => 'Декларативна доставка застосунків у Kubernetes прямо з Git-репозиторію з автоматичною синхронізацією.',
                'starts_at' => now()->addDays(14)->setTime(18, 0),
                'ends_at' => now()->addDays(14)->setTime(20, 30),
                'capacity' => 15,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['ci-cd'],
                'speaker_name' => 'Мустенко Алберт',
                'speaker_image' => 'mustenko.jpg',
                'title' => 'GitLab CI для контейнерних мікросервісів',
                'description' => 'Налаштування власних GitLab Runner, кешування шарів Docker та паралельний запуск тестів.',
                'starts_at' => now()->addDays(20)->setTime(10, 0),
                'ends_at' => now()->addDays(20)->setTime(13, 0),
                'capacity' => 14,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['ci-cd'],
                'speaker_name' => 'Валіана Курайд',
                'speaker_image' => 'kuraid.jpg',
                'title' => 'Infrastructure as Code: Terraform + Docker',
                'description' => 'Автоматичне розгортання інфраструктури та контейнерних середовищ за допомогою декларативних модулів Terraform.',
                'starts_at' => now()->addDays(11)->setTime(18, 0),
                'ends_at' => now()->addDays(11)->setTime(20, 30),
                'capacity' => 16,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['security-monitoring'],
                'speaker_name' => 'Дальматовський Дмитро',
                'speaker_image' => 'dalmatovskyi.jpg',
                'title' => 'Моніторинг контейнерів: Prometheus та Grafana',
                'description' => 'Збір метрик через cAdvisor, налаштування дашбордів Grafana та сповіщень Alertmanager у Telegram.',
                'starts_at' => now()->addDays(9)->setTime(16, 0),
                'ends_at' => now()->addDays(9)->setTime(19, 0),
                'capacity' => 20,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['security-monitoring'],
                'speaker_name' => 'Ланерина Оперрей',
                'speaker_image' => 'operrei.jpg',
                'title' => 'Безпека Docker-контейнерів та сканування Trivy',
                'description' => 'Запуск контейнерів без root-прав, пошук вразливостей в образах та обмеження ресурсів ядра.',
                'starts_at' => now()->addDays(16)->setTime(17, 0),
                'ends_at' => now()->addDays(16)->setTime(19, 30),
                'capacity' => 12,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['security-monitoring'],
                'speaker_name' => 'Сорубнєв Алекс',
                'speaker_image' => 'sorubniev.jpg',
                'title' => 'Захист кластера Kubernetes: RBAC, Network Policies та Falco',
                'description' => 'Практичний воркшоп із розмежування прав доступу, фільтрації мережевого трафіку та виявлення вторгнень у реальному часі.',
                'starts_at' => now()->addDays(17)->setTime(18, 0),
                'ends_at' => now()->addDays(17)->setTime(21, 0),
                'capacity' => 15,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['security-monitoring'],
                'speaker_name' => 'Грачинець Ілан',
                'speaker_image' => 'hrachynets.jpg',
                'title' => 'OpenTelemetry та розподілений трейсинг мікросервісів',
                'description' => 'Відстеження запитів між десятками контейнерів за допомогою OpenTelemetry Collector та візуалізація у Jaeger.',
                'starts_at' => now()->addDays(19)->setTime(16, 30),
                'ends_at' => now()->addDays(19)->setTime(19, 0),
                'capacity' => 18,
                'status' => 'published',
            ],
            [
                'category_id' => $categories['security-monitoring'],
                'speaker_name' => 'Свиталина Фоксанець',
                'speaker_image' => 'foksanets.jpg',
                'title' => 'Централізоване логування з Grafana Loki',
                'description' => 'Збір та аналіз логів із десятків контейнерів за допомогою Promtail та Loki без навантаження на диск.',
                'starts_at' => now()->addDays(22)->setTime(14, 0),
                'ends_at' => now()->addDays(22)->setTime(17, 0),
                'capacity' => 15,
                'status' => 'draft',
            ],
            [
                'category_id' => $categories['docker'],
                'speaker_name' => 'Мустенко Алберт',
                'speaker_image' => 'mustenko.jpg',
                'title' => 'Podman як альтернатива Docker без демона',
                'description' => 'Порівняння архітектури Podman і Docker, запуск rootless-контейнерів та сумісність CLI.',
                'starts_at' => now()->addDays(25)->setTime(11, 0),
                'ends_at' => now()->addDays(25)->setTime(13, 30),
                'capacity' => 15,
                'status' => 'draft',
            ],
            [
                'category_id' => $categories['kubernetes'],
                'speaker_name' => 'Дальматовський Дмитро',
                'speaker_image' => 'dalmatovskyi.jpg',
                'title' => 'Архівний інтенсив: міграція з Docker Swarm на K8s',
                'description' => 'Розбір реального кейсу перенесення продакшн-кластера без простою сервісів.',
                'starts_at' => now()->subDays(10)->setTime(10, 0),
                'ends_at' => now()->subDays(10)->setTime(14, 0),
                'capacity' => 20,
                'status' => 'archived',
            ],
        ];

        $items = collect($itemsData)->map(function ($data) use ($admin) {
            return Item::create(array_merge($data, [
                'created_by' => $admin->id,
            ]));
        });

        // 4. Заявки на участь (12 унікальних записів)
        $applicationsData = [
            [$users[0]->id, $items[0]->id, 'active'],
            [$users[0]->id, $items[1]->id, 'active'],
            [$users[0]->id, $items[4]->id, 'active'],
            [$users[0]->id, $items[9]->id, 'cancelled'],
            [$users[1]->id, $items[0]->id, 'active'],
            [$users[1]->id, $items[4]->id, 'active'],
            [$users[1]->id, $items[5]->id, 'active'],
            [$users[1]->id, $items[13]->id, 'active'],
            [$users[2]->id, $items[1]->id, 'active'],
            [$users[2]->id, $items[6]->id, 'active'],
            [$users[2]->id, $items[10]->id, 'cancelled'],
            [$users[2]->id, $items[14]->id, 'active'],
        ];

        foreach ($applicationsData as [$userId, $itemId, $status]) {
            Application::create([
                'user_id' => $userId,
                'item_id' => $itemId,
                'status' => $status,
            ]);
        }
    }
}