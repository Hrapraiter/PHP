<?php
	function create_triangle_pascal(int $rows = 7 , String $elem_size = '30px')
	{
		if ($rows < 1)return;
		function empty_writer(int $count)
		{
			for($i = 0;$i < $count;$i++)echo '<div class="triangle-pascal-elem-empty"></div>';
		}	
		$matrix = [[1]];
		for($i = 1;$i < $rows;$i++)
		{
			$matrix[$i]=[1];
			for($j = 1;$j <= $i ;$j++)
			{
				$matrix[$i][$j] = $matrix[$i-1][$j-1] + ($matrix[$i-1][$j] ?? 0);
			}
		}
		$max_size = $rows;
		$space_dynamic = $rows % 2 == 0 ? 1 : 0;
		echo '<div class="triangle-pascal-conrainer">';
		foreach($matrix as $line)
		{
			echo '<div class="triangle-pascal-line" style="--elem-size:'.$elem_size.';">';
			if (count($line)%2==$space_dynamic) echo '<div class="triangle-pascal-space"></div>';
			$empty_count = (int)($max_size / 2 - count($line)/2);
			empty_writer($empty_count);
			foreach($line as $value)
			{
				echo '<div class="triangle-pascal-elem">'.$value.'</div>';
			}
			empty_writer($empty_count);
			echo '</div>';
		}
		echo '</div>';
	}
?>