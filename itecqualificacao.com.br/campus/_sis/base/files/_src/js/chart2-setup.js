"use strict";

// Class definition
var KTamChartsChartsDemo = function() {

    // Private functions
    var chartBar = function(data) {
        var chart = AmCharts.makeChart("kt_amcharts_1", {
            "rtl": KTUtil.isRTL(),
            "type": "serial",
            "theme": "light",
            "dataProvider": data,
            "valueAxes": [{
                "gridColor": "#FFFFFF",
                "gridAlpha": 0.2,
                "dashLength": 0
            }],
            "gridAboveGraphs": true,
            "startDuration": 1,
            "graphs": [{
                "balloonText": "[[category]]: <b>[[value]]</b>",
                "fillAlphas": 0.8,
                "lineAlpha": 0.2,
                "type": "column",
                "valueField": "marks"
            }],
            "chartCursor": {
                "categoryBalloonEnabled": false,
                "cursorAlpha": 0,
                "zoomable": false
            },
            "categoryField": "option",
            "categoryAxis": {
                "gridPosition": "start",
                "gridAlpha": 0,
                "tickPosition": "start",
                "tickLength": 20
            },
            "export": {
                "enabled": true
            }

        });
    }

    var chartPizza = function(data) {

        var chart = AmCharts.makeChart("kt_amcharts_12", {
            "type": "pie",
            "theme": "light",
            "dataProvider": data,
            "valueField": "data",
            "titleField": "title",
            "balloon": {
                "fixedPosition": true
            }
        });
    }
    


    return {
        // public functions
        init: function(bar, pizza) {
            chartBar(bar);
            chartPizza(pizza);
            
        }
    };
}();

function callChart(bar, pizza) {
    KTamChartsChartsDemo.init(bar, pizza);
}
