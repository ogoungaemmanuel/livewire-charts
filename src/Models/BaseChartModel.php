<?php


namespace Xslain\LivewireCharts\Models;

use Xslain\LivewireCharts\Models\Traits\HasAnimation;
use Xslain\LivewireCharts\Models\Traits\HasAxis;
use Xslain\LivewireCharts\Models\Traits\HasColors;
use Xslain\LivewireCharts\Models\Traits\HasDataLabels;
use Xslain\LivewireCharts\Models\Traits\HasGrid;
use Xslain\LivewireCharts\Models\Traits\HasJsonConfig;
use Xslain\LivewireCharts\Models\Traits\HasLegend;
use Xslain\LivewireCharts\Models\Traits\HasSparkline;
use Xslain\LivewireCharts\Models\Traits\HasStroke;
use Xslain\LivewireCharts\Models\Traits\HasTheme;
use Xslain\LivewireCharts\Models\Traits\HasTitle;

/**
 * Class BaseChartModel
 * @package Xslain\LivewireCharts\Models
 */
class BaseChartModel
{
    use HasTitle;
    use HasAnimation;
    use HasAxis;
    use HasStroke;
    use HasLegend;
    use HasDataLabels;
    use HasSparkline;
    use HasGrid;
    use HasColors;
    use HasTheme;
    use HasJsonConfig;

    public function __construct()
    {
        $this->initTitle();
        $this->initAnimation();
        $this->initAxis();
        $this->initStroke();
        $this->initLegend();
        $this->initDataLabels();
        $this->initSparkline();
        $this->initGrid();
        $this->initColors();
        $this->initTheme();
        $this->initJsonConfig();
    }

    public function reactiveKey()
    {
        return md5(json_encode($this->toArray()));
    }

    public function toArray()
    {
        return array_merge(
            $this->titleToArray(),
            $this->animationToArray(),
            $this->axisToArray(),
            $this->strokeToArray(),
            $this->legendToArray(),
            $this->dataLabelsToArray(),
            $this->sparklineToArray(),
            $this->gridToArray(),
            $this->colorsToArray(),
            $this->themeToArray(),
            $this->jsonConfigToArray(),
        );
    }

    public function fromArray($array)
    {
        $this->titleFromArray($array);
        $this->animationFromArray($array);
        $this->axisFromArray($array);
        $this->strokeFromArray($array);
        $this->legendFromArray($array);
        $this->dataLabelsFromArray($array);
        $this->sparklineFromArray($array);
        $this->gridFromArray($array);
        $this->colorsFromArray($array);
        $this->themeFromArray($array);
        $this->jsonConfigFromArray($array);
    }
}
