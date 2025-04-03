<?php

/** @va CalculationHistory $model */

echo '<h1>Детали расчета</h1>';
echo '<p>Тип сырья: ' . $model->type . '</p>';
echo '<p>Тоннаж: ' . $model->tonnage . '</p>';
echo '<p>Месяц: ' . $model->month . '</p>';
echo '<p>Результат: ' . $model->result . '</p>';
echo '<p>Дата создания: ' . $model->created_at . '</p>';
