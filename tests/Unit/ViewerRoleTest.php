<?php

namespace Tests\Unit;

use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\Se2026AnomaliCatatanResource;
use App\Filament\Resources\SurveyResource;
use App\Filament\Resources\TeamResource;
use App\Models\Category;
use App\Models\User;
use Tests\TestCase;

class ViewerRoleTest extends TestCase
{
    public function test_viewer_is_read_only_across_alfath_resources(): void
    {
        $viewer = new User([
            'name' => 'Viewer Admin',
            'email' => 'admin@gmail.com',
            'role' => 'viewer',
        ]);

        $this->actingAs($viewer);

        $category = new Category;

        $this->assertTrue($viewer->isViewer());
        $this->assertTrue(CategoryResource::canViewAny());
        $this->assertFalse(CategoryResource::canCreate());
        $this->assertFalse(CategoryResource::canEdit($category));
        $this->assertFalse(CategoryResource::canDelete($category));
        $this->assertFalse(TeamResource::canCreate());
        $this->assertFalse(SurveyResource::canDeleteAny());
        $this->assertFalse(Se2026AnomaliCatatanResource::canCreate());

        $adib = new User([
            'name' => 'Adib',
            'email' => 'muammal.adib@bps.go.id',
            'role' => 'super_admin',
        ]);

        $this->actingAs($adib);

        $this->assertFalse($adib->isViewer());
        $this->assertTrue($adib->isSuperAdmin());
        $this->assertTrue(CategoryResource::canCreate());
        $this->assertTrue(CategoryResource::canEdit($category));
    }
}
