<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Page;
use Illuminate\Database\Seeder;

/** Editable homepage blocks (Admin → Pages → "/"). The hero and research areas come from here. */
class HomePageSeeder extends Seeder
{
    public function run(): void
    {
        if (Page::withTrashed()->where('path', '/')->exists()) {
            return;
        }
        $p = new Page([
            'path' => '/', 'title' => 'Home', 'layout' => 'landing',
            'summary' => 'The Harish-Chandra Research Institute (HRI), Prayagraj, is a premier institute for fundamental research in mathematics and theoretical physics, aided by the Department of Atomic Energy, Government of India.',
            'sections' => [
                ['id' => 'hero', 'type' => 'hero', 'visible' => true, 'data' => [
                    'eyebrow' => 'Prayagraj · Department of Atomic Energy',
                    'heading' => 'Fundamental research in mathematics and theoretical physics',
                    'body' => 'Named after Harish-Chandra, one of the most influential mathematicians of the twentieth century, HRI is home to researchers working on questions at the foundations of mathematics and physics, from automorphic forms and number theory to string theory, quantum information and the early universe.',
                    'cta_label' => 'Explore our research', 'cta_url' => '/academics/physics/research/', 'image' => null, 'image_alt' => null]],
                ['id' => 'areas', 'type' => 'cards', 'visible' => true, 'data' => [
                    'heading' => 'Research areas', 'intro' => null, 'items' => [
                        ['title' => 'Number Theory', 'body' => 'Analytic and algebraic number theory, modular forms, L-functions.', 'url' => '/academics/mathematics/research/', 'symbol' => 'ζ'],
                        ['title' => 'Algebra & Geometry', 'body' => 'Representation theory, harmonic analysis, algebraic and differential geometry.', 'url' => '/academics/mathematics/research/', 'symbol' => '∮'],
                        ['title' => 'String Theory', 'body' => 'Quantum gravity, string field theory and black-hole physics.', 'url' => '/academics/physics/research/', 'symbol' => '𝒮'],
                        ['title' => 'Quantum Information', 'body' => 'Entanglement, quantum communication and computation.', 'url' => '/academics/physics/research/', 'symbol' => '|ψ⟩'],
                        ['title' => 'Astrophysics & Cosmology', 'body' => 'Early universe, gravitational waves, galaxy formation.', 'url' => '/academics/physics/research/', 'symbol' => 'Λ'],
                        ['title' => 'Condensed Matter & Phenomenology', 'body' => 'Strongly correlated systems, collider and neutrino physics.', 'url' => '/academics/physics/research/', 'symbol' => 'ℏ'],
                    ]]],
                ['id' => 'admissions', 'type' => 'cards', 'visible' => true, 'data' => [
                    'heading' => 'Study at HRI', 'intro' => 'HRI runs Ph.D., integrated Ph.D. and M.Sc. programmes in collaboration with the Homi Bhabha National Institute (HBNI).', 'items' => [
                        ['title' => 'Admission in Mathematics', 'body' => 'Ph.D. programme in mathematics: eligibility, selection and timelines.', 'url' => '/academics/mathematics/grad-studies/', 'symbol' => null],
                        ['title' => 'Admission in Physics', 'body' => 'Ph.D., I.Ph.D. and M.Sc. in physics through JEST and HRI selection.', 'url' => '/academics/physics/grad-studies/', 'symbol' => null],
                        ['title' => 'Postdoctoral Fellowships', 'body' => 'Fellowships in mathematics and physics, applications open year-round.', 'url' => '/academics/physics/pdf-fellowships/', 'symbol' => null],
                        ['title' => 'Visiting Students', 'body' => 'Summer and visiting student programmes.', 'url' => '/academics/physics/phy-vsp/', 'symbol' => null],
                    ]]],
            ],
        ]);
        $p->status = ContentStatus::Published;
        $p->published_at = now();
        $p->save();
    }
}
