<?php

class Quadratic {
    private float $a;
    private float $b;
    private float $c;

    public function __construct($a, $b, $c) {
        $this->a = (float)$a;
        $this->b = (float)$b;
        $this->c = (float)$c;
    }

    public function discriminant(): float {
        return $this->b * $this->b - 4 * $this->a * $this->c;
    }

    public function solve(): array {
        $eps = 1e-12;

   
        if (abs($this->a) < $eps) {
            if (abs($this->b) < $eps) {

                if (abs($this->c) < $eps) {
         return ['type' => 'degenerate', 'message' => 'Infinitely many solutions (0 = 0).'];
                } else {
 return ['type' => 'degenerate', 'message' => 'No solution (c ≠ 0).'];
                }
            }
            $x = -$this->c / $this->b;
            return ['type' => 'linear', 'x' => $x];
        }

        $D = $this->discriminant();
        $twoA = 2 * $this->a;

 if ($D > $eps) {
            $sqrtD = sqrt($D);
            $x1 = (-$this->b + $sqrtD) / $twoA;
            $x2 = (-$this->b - $sqrtD) / $twoA;
            return ['type' => 'two_real', 'x1' => $x1, 'x2' => $x2, 'D' => $D];
        } elseif (abs($D) <= $eps) {
            $x = (-$this->b) / $twoA;
            return ['type' => 'double_root', 'x' => $x, 'D' => 0.0];
        } else {
            $sqrtAbsD = sqrt(-$D);
            $real = (-$this->b) / $twoA;
            $imag = $sqrtAbsD / $twoA;
            return ['type' => 'complex', 'x1' => [$real, $imag], 'x2' => [$real, -$imag], 'D' => $D];
        }
    }

public function vertex(): array {
        $h = -$this->b / (2 * $this->a);
        $k = $this->a * $h * $h + $this->b * $h + $this->c;
        return [$h, $k];
    }

public function axisOfSymmetry(): float {
        return -$this->b / (2 * $this->a);
    }

public function __toString(): string {
        return self::formatEquation($this->a, $this->b, $this->c) . " = 0";
    }

private static function signTerm($coef, $label) {
        if ($coef == 0.0) return '';
$sign = $coef < 0 ? ' - ' : ' + ';
    $abs = abs($coef);
        return $sign . ($label === 'x^2' ? ($abs . 'x^2')
            : ($label === 'x' ? ($abs . 'x') : $abs));
    }

public static function formatEquation($a, $b, $c): string {

        $s = ($a < 0 ? '-' : '') . abs($a) . 'x^2';
        $s .= self::signTerm($b, 'x');
        $s .= self::signTerm($c, 'const');
        return $s;
    }
}

function fmt($n, $decimals = 6) {

    $n = abs($n) < 1e-12 ? 0.0 : $n;
    return rtrim(rtrim(number_format($n, $decimals, '.', ''), '0'), '.');
}


$a = isset($_GET['a']) ? $_GET['a'] : 1;
$b = isset($_GET['b']) ? $_GET['b'] : -3;
$c = isset($_GET['c']) ? $_GET['c'] : -10;

$Q = new Quadratic($a, $b, $c);
$sol = $Q->solve();
[$vx, $vy] = (abs($a) < 1e-12) ? [null, null] : $Q->vertex();
$axis = (abs($a) < 1e-12) ? null : $Q->axisOfSymmetry();

header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Quadratic Solver</title></head>
<body>
<h2>Quadratic Equation Solver</h2>
<p><strong>Equation:</strong> <?= htmlspecialchars((string)$Q) ?></p>

<?php if ($sol['type'] === 'two_real'): ?>
<p><strong>Discriminant (D):</strong> <?= fmt($sol['D']) ?> &gt; 0</p>
<p><strong>Roots:</strong> x₁ = <?= fmt($sol['x1']) ?>, x₂ = <?= fmt($sol['x2']) ?></p>
<?php elseif ($sol['type'] === 'double_root'): ?>
    <p><strong>Discriminant (D):</strong> 0</p>
    <p><strong>Root:</strong> x = <?= fmt($sol['x']) ?> (double root)</p>
<?php elseif ($sol['type'] === 'complex'): ?>
    <p><strong>Discriminant (D):</strong> <?= fmt($sol['D']) ?> &lt; 0</p>
    <p><strong>Roots:</strong>
        x₁ = <?= fmt($sol['x1'][0]) ?> + <?= fmt($sol['x1'][1]) ?>i,
        x₂ = <?= fmt($sol['x2'][0]) ?> <?= ($sol['x2'][1] < 0 ? '-' : '+') . ' ' . fmt(abs($sol['x2'][1])) ?>i
    </p>
<?php elseif ($sol['type'] === 'linear'): ?>
    <p><strong>Note:</strong> a = 0, equation is linear.</p>
    <p><strong>Solution:</strong> x = <?= fmt($sol['x']) ?></p>
<?php else: ?>
    <p><strong><?= htmlspecialchars($sol['message']) ?></strong></p>
<?php endif; ?>

<?php if ($axis !== null): ?>
    <p><strong>Axis of symmetry:</strong> x = <?= fmt($axis) ?></p>
    <p><strong>Vertex:</strong> (<?= fmt($vx) ?>, <?= fmt($vy) ?>)</p>
<?php endif; ?>

<hr>
<form method="get">
    <label>a: <input type="number" name="a" step="any" value="<?= htmlspecialchars((string)$a) ?>"></label>
    <label>b: <input type="number" name="b" step="any" value="<?= htmlspecialchars((string)$b) ?>"></label>
    <label>c: <input type="number" name="c" step="any" value="<?= htmlspecialchars((string)$c) ?>"></label>
    <button type="submit">Solve</button>
</form>
</body>
</html>
