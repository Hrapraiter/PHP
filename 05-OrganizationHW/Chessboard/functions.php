<?php
	const DESCRIPTOR_GET = 0;
	const DESCRIPTOR_SET = 1;
	function __get_set_descriptor(int $flag ,String $value = '')
	{
		static $descriptor = 'div';
		if(!$flag)return $descriptor;
		else $descriptor = $value;
	}
	function get_descriptor():String            { return __get_set_descriptor(DESCRIPTOR_GET);   }
	function set_descriptor(String $value):void { __get_set_descriptor(DESCRIPTOR_SET , $value); }

	function get_cell(String $next_classes):String
	{
		return '<'.get_descriptor() .' class="cell '. $next_classes . '"></'. get_descriptor() .'>';
	}
	function get_black_cell(){return get_cell("black");}
	function get_white_cell(){return get_cell("white");}

    function empty_symbol(){return '<'.get_descriptor().' class="symbol"></'.get_descriptor().'>';}     
	function get_symbol(String $symbol , String $rotate = '0'):String
	{
		return ('<'.get_descriptor().' class="symbol">'.
					'<div style="rotate:'.$rotate.';">'.$symbol. '</div>'.
				'</'.get_descriptor().'>');
	}

	function create_chessboard(int $chessboard_size = 8 , String $cell_size = '50px'):void
	{
        if ($chessboard_size < 1)return;
        $old_descriptor = get_descriptor();
        set_descriptor('td');

		echo '<table class="chessboard">';
        /*
        echo '<thead>';
    
        for($i = 0; $i < $chessboard_size+2;$i++)
        {
            echo '<tr><th></th></tr>';
        }
        echo '</thead>';
        */
        echo '<tbody style="--cell-size:'.$cell_size.'">';
    

        echo empty_symbol();
        for($i = $chessboard_size;$i > 0 ;$i--)echo get_symbol($i , '180deg');// up_number_line
        echo empty_symbol();

        for($i = 0; $i < $chessboard_size; $i++)
        {
            echo '<tr>';
            echo get_symbol(chr(65+$i) , '0deg');
            for($j = 0; $j < $chessboard_size;$j++)
            {
                if($j % 2 == 0) echo $i % 2 == 0 ? get_white_cell() : get_black_cell();
                else            echo $i % 2 == 0 ? get_black_cell() : get_white_cell();
            }
            echo get_symbol(chr(65+$chessboard_size-$i-1) , '180deg');
            echo '</tr>';
        }
        
        echo empty_symbol();
        for($i = 1;$i <= $chessboard_size;$i++)echo get_symbol($i , '0deg');// down_number_line
        echo empty_symbol();
        
        echo '</tbody>';
        echo '</table>';

        set_descriptor($old_descriptor);
	}
?>