<?php

namespace Xslain\LivewireCharts\Facades;

use Xslain\LivewireCharts\Models\AreaChartModel;
use Xslain\LivewireCharts\Models\ColumnChartModel;
use Xslain\LivewireCharts\Models\LineChartModel;
use Xslain\LivewireCharts\Models\PieChartModel;
use Xslain\LivewireCharts\Models\RadarChartModel;
use Xslain\LivewireCharts\Models\RadialChartModel;
use Xslain\LivewireCharts\Models\TreeMapChartModel;
use Illuminate\Support\Facades\Facade;

/**
 * Class LivewireCharts
 * @package Xslain\LivewireCharts\Facades
 * @method static LineChartModel lineChartModel()
 * @method static LineChartModel multiLineChartModel()
 * @method static ColumnChartModel columnChartModel()
 * @method static ColumnChartModel multiColumnChartModel()
 * @method static AreaChartModel areaChartModel()
 * @method static PieChartModel pieChartModel()
 * @method static RadarChartModel radarChartModel()
 * @method static TreeMapChartModel treeMapChartModel()
 * @method static RadialChartModel radialChartModel()
 */
class LivewireCharts extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'livewirecharts';
    }
}
