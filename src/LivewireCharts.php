<?php


namespace Xslain\LivewireCharts;


use Xslain\LivewireCharts\Models\AreaChartModel;
use Xslain\LivewireCharts\Models\ColumnChartModel;
use Xslain\LivewireCharts\Models\LineChartModel;
use Xslain\LivewireCharts\Models\PieChartModel;
use Xslain\LivewireCharts\Models\RadarChartModel;
use Xslain\LivewireCharts\Models\RadialChartModel;
use Xslain\LivewireCharts\Models\TreeMapChartModel;

class LivewireCharts
{
    public function lineChartModel()
    {
        return (new LineChartModel)
            ->singleLine();
    }

    public function multiLineChartModel()
    {
        return (new LineChartModel)
            ->multiLine();
    }

    public function columnChartModel()
    {
        return (new ColumnChartModel)
            ->singleColumn();
    }

    public function multiColumnChartModel()
    {
        return (new ColumnChartModel)
            ->multiColumn();
    }

    public function areaChartModel()
    {
        return new AreaChartModel;
    }

    public function pieChartModel()
    {
        return new PieChartModel;
    }

    public function radarChartModel()
    {
        return new RadarChartModel();
    }

    public function treeMapChartModel(): TreeMapChartModel
    {
        return new TreeMapChartModel();
    }

    public function radialChartModel(): RadialChartModel
    {
        return new RadialChartModel();
    }
}
