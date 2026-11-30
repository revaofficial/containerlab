<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;

class PageController extends Controller
{
    public function speakers()
    {
        $speakers = [
            [
                'name' => 'Свиталина Фоксанець',
                'role' => 'Senior DevOps Engineer',
                'image' => 'foksanets.jpg',
                'bio' => 'Спеціалізується на Docker, GitOps (ArgoCD), StatefulSets у Kubernetes та централізованому логуванні.',
            ],
            [
                'name' => 'Ланерина Оперрей',
                'role' => 'Cloud Security & CI/CD Lead',
                'image' => 'operrei.jpg',
                'bio' => 'Експертка з безпеки контейнерів, сканування вразливостей Trivy, Helm Charts та автоматизації в GitHub Actions.',
            ],
            [
                'name' => 'Дальматовський Дмитро',
                'role' => 'Kubernetes Architect',
                'image' => 'dalmatovskyi.jpg',
                'bio' => 'Проєктує високонавантажені кластери Kubernetes, налаштовує моніторинг Prometheus + Grafana та Docker Compose.',
            ],
            [
                'name' => 'Мустенко Алберт',
                'role' => 'Platform & Infrastructure Engineer',
                'image' => 'mustenko.jpg',
                'bio' => 'Оптимізує Docker-образи (Multi-stage builds), працює з Ingress Controller, GitLab CI та rootless-контейнерами Podman.',
            ],
            [
                'name' => 'Едґар Крупітсон',
                'role' => 'Site Reliability Engineer (SRE)',
                'image' => 'crupitsa.jpg',
                'bio' => 'Відповідає за відмовостійкість продакшн-кластерів, автоскейлінг Kubernetes та аварійне відновлення сервісів.',
            ],
            [
                'name' => 'Сорубнєв Алекс',
                'role' => 'DevSecOps Specialist',
                'image' => 'sorubniev.jpg',
                'bio' => 'Будує захищені контейнерні середовища, налаштовує Network Policies, Falco та контроль доступу RBAC у кластерах.',
            ],
            [
                'name' => 'Тем’яненко Бодя',
                'role' => 'Docker & Cloud Native Engineer',
                'image' => 'temianenko.jpg',
                'bio' => 'Практик із контейнеризації мікросервісів, локальних dev-середовищ та оптимізації мережевої взаємодії в Docker.',
            ],
            [
                'name' => 'Валіана Курайд',
                'role' => 'CI/CD & Automation Architect',
                'image' => 'kuraid.jpg',
                'bio' => 'Автоматизує доставку коду через GitHub Actions, Terraform та Ansible для гібридних хмарних інфраструктур.',
            ],
            [
                'name' => 'Грачинець Ілан',
                'role' => 'Observability & Tracing Lead',
                'image' => 'hrachynets.jpg',
                'bio' => 'Спеціалізується на OpenTelemetry, розподіленому трейсингу Jaeger та побудові прозорого моніторингу мікросервісів.',
            ],
        ];

        foreach ($speakers as &$speaker) {$speaker['workshops_count'] = Item::where('status', 'published')
                ->where('speaker_name', $speaker['name'])
                ->count();
        }

        return view('pages.speakers', compact('speakers'));
    }

    public function schedule()
    {
        $items = Item::with('category')
            ->withCount('activeApplications')
            ->where('status', 'published')
            ->orderBy('starts_at')
            ->get();

        return view('pages.schedule', compact('items'));
    }

    public function about()
    {
        $stats = [
            'workshops' => Item::where('status', 'published')->count(),
            'categories' => Category::count(),
            'users' => User::count(),
            'speakers' => 9,
        ];

        return view('pages.about', compact('stats'));
    }

    public function contacts()
    {
        return view('pages.contacts');
    }
}