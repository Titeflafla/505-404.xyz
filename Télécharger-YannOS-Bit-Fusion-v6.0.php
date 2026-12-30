<?php
declare(strict_types=1);
/* YannOS ::php-v6-0:: | Bit Fusion Phonetic CCV | PHP 8+ */
final class BitFusionCCV {
    private const C = 'bcdfghjklmnprstv';
    private const V = 'aeiou';
    public static function encode(string $text): string {
        $words = [];
        for ($i=0, $n=strlen($text); $i<$n; $i++) {
            $b=ord($text[$i]);
            $words[] = self::C[intdiv($b,80)] . self::C[intdiv($b%80,5)] . self::V[$b%5];
        }
        return implode('-', $words);
    }
    public static function decode(string $encoded): string {
        $encoded=trim($encoded);
        if ($encoded==='') return '';
        // Spaces and newlines are allowed as visual separators; hyphens are canonical.
        $tokens=preg_split('/[\s-]+/', $encoded);
        if ($tokens===false) throw new InvalidArgumentException('Séparateurs invalides.');
        $result='';
        foreach ($tokens as $index=>$word) {
            if (strlen($word)!==3) throw new InvalidArgumentException('Bloc '.($index+1).' : longueur différente de 3.');
            $a=strpos(self::C,$word[0]);
            $b=strpos(self::C,$word[1]);
            $v=strpos(self::V,$word[2]);
            if ($a===false || $b===false || $v===false) throw new InvalidArgumentException('Bloc '.($index+1).' invalide : '.$word);
            $byte=$a*80+$b*5+$v;
            if ($byte>255) throw new InvalidArgumentException('Bloc '.($index+1).' hors plage 0..255.');
            $result.=chr($byte);
        }
        if (preg_match('//u',$result)!==1) throw new InvalidArgumentException('Décodage impossible : octets non UTF-8.');
        return $result;
    }
    public static function group3(string $encoded): string {
        if ($encoded==='') return '';
        return implode("\n",array_map(static fn(array $group): string => implode('-', $group),array_chunk(explode('-',$encoded),3)));
    }
    public static function phase(int $byte): array {
        if ($byte<0 || $byte>255) throw new InvalidArgumentException('Octet invalide.');
        $theta=2*M_PI*$byte/256;
        return ['theta'=>$theta,'real'=>cos($theta),'imag'=>sin($theta)];
    }
}
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function selftest(): array {
    $samples=['', 'Hello, World!', 'ReBoot Terminé 😈', "echo(\"Hello, World!\");\n::END", "\0\x01\x7F", '🐷🧬🚀'];
    $tests=[];
    foreach ($samples as $i=>$sample) {
        $encoded=BitFusionCCV::encode($sample);
        $tests['roundtrip '.($i+1)]=BitFusionCCV::decode($encoded)===$sample;
    }
    for ($i=0;$i<128;$i++) {
        $s=chr($i);
        // ASCII bytes are valid UTF-8 individually.
        $tests['ASCII octet '.$i]=BitFusionCCV::decode(BitFusionCCV::encode($s))===$s;
    }
    foreach (['abc','vva','bba-xyz','bba--x','zzb','vvv'] as $bad) {
        try { BitFusionCCV::decode($bad); $tests['reject '. $bad]=false; }
        catch (InvalidArgumentException $e) { $tests['reject '.$bad]=true; }
    }
    return $tests;
}
if (PHP_SAPI==='cli') {
    $tests=selftest();
    $failed=array_keys(array_filter($tests,static fn(bool $ok): bool => !$ok));
    echo 'YannOS ::php-v6-0:: tests: '.(count($tests)-count($failed)).'/'.count($tests)." OK\n";
    foreach ($failed as $name) echo "FAIL: $name\n";
    exit($failed ? 1 : 0);
}
$original=''; $encoded=''; $decoded=''; $grouped=''; $error=''; $mode='encode';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $mode=(string)($_POST['mode']??'encode');
    $input=$_POST['input']??'';
    try {
        if (!is_string($input)) throw new InvalidArgumentException('Entrée incorrecte.');
        if (strlen($input)>65536) throw new InvalidArgumentException('Maximum : 64 Kio par opération.');
        if ($mode==='encode') {
            if (preg_match('//u',$input)!==1) throw new InvalidArgumentException('Texte UTF-8 requis.');
            $original=$input;
            $encoded=BitFusionCCV::encode($original);
            $decoded=BitFusionCCV::decode($encoded);
        } elseif ($mode==='decode') {
            $encoded=trim($input);
            $decoded=BitFusionCCV::decode($encoded);
            $original=$decoded;
        } else throw new InvalidArgumentException('Mode inconnu.');
        $grouped=BitFusionCCV::group3(BitFusionCCV::encode($decoded));
    } catch (Throwable $e) { $error=$e->getMessage(); }
}
$ok=$error==='' && hash('sha256',$original)===hash('sha256',$decoded);
?><!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>YannOS ::php-v6-0:: Bit Fusion</title>
<style>
:root{color-scheme:dark;font-family:system-ui,Arial,sans-serif;background:#090e1b;color:#e8f4ff}*{box-sizing:border-box}body{max-width:1000px;margin:0 auto;padding:24px}h1{color:#74f6c8}p{line-height:1.5}.panel{background:#141d30;border:1px solid #334564;border-radius:16px;padding:20px;margin:16px 0}textarea{display:block;width:100%;min-height:150px;padding:12px;border-radius:10px;border:1px solid #6480a4;background:#0a1221;color:#eafff5;font:14px/1.5 ui-monospace,monospace;resize:vertical}button{background:#71f0bc;color:#09211b;border:0;border-radius:9px;padding:12px 20px;font-weight:800;cursor:pointer}button:hover{background:#a1ffda}label{display:block;margin:12px 0 6px;font-weight:650}select{background:#0a1221;color:white;padding:10px;border-radius:8px;border:1px solid #6480a4}.error{color:#ff9a9a}.good{color:#71f0bc}small{color:#b9c9df}code{overflow-wrap:anywhere}textarea:focus-visible,button:focus-visible,select:focus-visible{outline:3px solid #f8cc6b;outline-offset:2px}

/* Visualiseur Bit Fusion */
.vizgrid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:20px;align-items:center}
#fusionSphere{display:block;width:100%;max-width:420px;aspect-ratio:1;margin:auto;background:radial-gradient(circle at 50% 50%,#14284c,#080e1b 72%);border-radius:50%;border:1px solid #4b7e9e}
.wordlist{display:flex;flex-wrap:wrap;gap:6px;max-height:260px;overflow:auto;padding:10px;background:#0a1221;border-radius:10px}
.wordchip{padding:5px 7px;border-radius:6px;background:#263852;color:#e9f8ff;font:12px ui-monospace,monospace;border:1px solid transparent}
.wordchip.active{background:#69f0bc;color:#061a16;border-color:#fff;transform:scale(1.08)}
.vizcontrols{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin:12px 0}
.vizcontrols input{max-width:140px}#vizStatus{min-height:2.5em;color:#9cead3;overflow-wrap:anywhere}
@media(max-width:650px){.vizgrid{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){.wordchip{transition:none}}
</style></head><body>
<h1>🧬 YannOS ::php-v6-0:: 😈</h1><p>Bit Fusion Phonetic : <strong>CCV</strong> (2 consonnes + 1 voyelle). Encodage réversible des octets UTF-8. 🐷🚀</p>
<section class="panel"><form method="post"><label for="mode">Opération</label><select id="mode" name="mode"><option value="encode" <?= $mode==='encode'?'selected':'' ?>>Encoder</option><option value="decode" <?= $mode==='decode'?'selected':'' ?>>Décoder</option></select><label for="input">Texte ou blocs CCV</label><textarea id="input" name="input" maxlength="65536" placeholder="Hello, World! ou bti-cge-cho..." required><?=h((string)($_POST['input']??''))?></textarea><p><button type="submit">⚡ Exécuter</button></p></form></section>
<?php if ($error!==''): ?><div class="panel error" role="alert">⚠️ <?=h($error)?></div><?php elseif ($_SERVER['REQUEST_METHOD']==='POST'): ?>
<section class="panel"><p class="good">✅ SHA-256 aller-retour : <?=$ok?'OK':'ERREUR'?></p><small><?=strlen($original)?> octets UTF-8 • <?=strlen($original)?> mots CCV</small><label for="encoded">Encodé</label><textarea id="encoded" readonly><?=h(BitFusionCCV::encode($original))?></textarea><label for="grouped">GroupBy3</label><textarea id="grouped" readonly><?=h($grouped)?></textarea><label for="decoded">Décodé</label><textarea id="decoded" readonly><?=h($decoded)?></textarea></section>
<?php endif; ?>
<section class="panel"><h2>🧪 Exemples</h2><p><code>Hello, World!</code> ⇄ <code><?=h(BitFusionCCV::encode('Hello, World!'))?></code></p><p><code>😈</code> ⇄ <code><?=h(BitFusionCCV::encode('😈'))?></code></p><p><small>CLI : php yannos_bitfusion_v6.php lance les tests. Le cercle de phase est une représentation mathématique, pas du chiffrement quantique.</small></p></section>
<section class="panel" id="bitFusionViz">
<h2>🔮 Boule Bit Fusion : animation des mots CCV</h2>
<p><small>Chaque mot CCV représente un octet. Son angle est θ = 2π × octet / 256. La sphère est une représentation visuelle, pas un phénomène quantique réel.</small></p>
<div class="vizcontrols">
<button type="button" id="vizPlay">▶ Lecture</button><button type="button" id="vizReset">↺ Recommencer</button>
<label for="vizSpeed">Vitesse</label><input type="range" id="vizSpeed" min="1" max="20" value="6"><output id="vizSpeedLabel">6 mots/s</output>
</div>
<div class="vizgrid"><canvas id="fusionSphere" width="420" height="420" aria-label="Cercle de phase Bit Fusion avec un point par mot"></canvas>
<div><p id="vizStatus" aria-live="polite">Prêt pour la fusion 🧬</p><div id="vizWords" class="wordlist" aria-label="Mots encodés"></div></div></div>
</section>
<script>
(()=>{
'use strict';
const root=document.getElementById('bitFusionViz');
const canvas=root.querySelector('#fusionSphere'), ctx=canvas.getContext('2d');
const wordsEl=root.querySelector('#vizWords'), status=root.querySelector('#vizStatus');
const play=root.querySelector('#vizPlay'), reset=root.querySelector('#vizReset');
const speed=root.querySelector('#vizSpeed'), speedLabel=root.querySelector('#vizSpeedLabel');
const C='bcdfghjklmnprstv', V='aeiou';
const encoded=<?=json_encode(BitFusionCCV::encode($decoded), JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
const words=encoded?encoded.split('-'):[];
const bytes=words.map(w=>C.indexOf(w[0])*80+C.indexOf(w[1])*5+V.indexOf(w[2]));
let index=-1,playing=false,last=0,accum=0,raf=0;
const maxWords=4096;
const visibleCount=Math.min(words.length,maxWords);
const chips=[];
for(let i=0;i<visibleCount;i++){
 const span=document.createElement('span');span.className='wordchip';span.textContent=words[i];span.title='Octet '+bytes[i];wordsEl.appendChild(span);chips.push(span);
}
if(words.length>maxWords){const msg=document.createElement('p');msg.textContent='Affichage limité aux '+maxWords+' premiers mots.';wordsEl.appendChild(msg);}
function draw(){
 const w=canvas.width,h=canvas.height,cx=w/2,cy=h/2,r=155;
 ctx.clearRect(0,0,w,h);
 ctx.strokeStyle='#416c89';ctx.lineWidth=2;
 for(let ring=1;ring<=3;ring++){ctx.beginPath();ctx.arc(cx,cy,r*ring/3,0,Math.PI*2);ctx.stroke();}
 ctx.beginPath();ctx.moveTo(cx-r-12,cy);ctx.lineTo(cx+r+12,cy);ctx.moveTo(cx,cy-r-12);ctx.lineTo(cx,cy+r+12);ctx.stroke();
 const count=Math.min(index+1,words.length);
 // For long inputs, display a bounded history to keep animation responsive.
 for(let j=Math.max(0,count-1024);j<count;j++){
   const a=2*Math.PI*bytes[j]/256-Math.PI/2;
   const x=cx+r*Math.cos(a),y=cy+r*Math.sin(a);
   ctx.fillStyle='hsla('+Math.round(bytes[j]*360/256)+',95%,65%,'+(j===index?1:0.33)+')';
   ctx.beginPath();ctx.arc(x,y,j===index?8:2.5,0,Math.PI*2);ctx.fill();
 }
 if(index>=0){
  const a=2*Math.PI*bytes[index]/256-Math.PI/2;
  const x=cx+r*Math.cos(a),y=cy+r*Math.sin(a);
  ctx.strokeStyle='#8af7d0';ctx.lineWidth=2;ctx.beginPath();ctx.moveTo(cx,cy);ctx.lineTo(x,y);ctx.stroke();
  ctx.fillStyle='#e9fff7';ctx.font='bold 17px monospace';ctx.textAlign='center';ctx.fillText(words[index]+'  ['+bytes[index]+']',cx,cy+7);
 }
}
function update(){
 chips.forEach((chip,i)=>chip.classList.toggle('active',i===index));
 if(index>=0){status.textContent='Mot '+(index+1)+' / '+words.length+' : '+words[index]+' | octet '+bytes[index]+' | θ '+(2*Math.PI*bytes[index]/256).toFixed(3)+' rad';
  if(index<chips.length && index%3===0)chips[index].scrollIntoView({block:'nearest'});
 }else status.textContent=words.length?'Prêt : '+words.length+' mots à visualiser 🧬':'Encode un texte pour lancer la boule 🔮';
 draw();
}
function stop(){playing=false;play.textContent='▶ Lecture';cancelAnimationFrame(raf);}
function frame(time){
 if(!playing)return;
 if(last){accum+=Math.min(0.2,(time-last)/1000);}
 last=time;
 const interval=1/Number(speed.value);
 while(accum>=interval && index<words.length-1){index++;accum-=interval;}
 update();
 if(index>=words.length-1){stop();return;}
 raf=requestAnimationFrame(frame);
}
play.addEventListener('click',()=>{
 if(playing){stop();return;}
 if(!words.length)return;
 if(index>=words.length-1)index=-1;
 playing=true;last=0;accum=0;play.textContent='⏸ Pause';raf=requestAnimationFrame(frame);
});
reset.addEventListener('click',()=>{stop();index=-1;last=0;accum=0;update();});
speed.addEventListener('input',()=>{speedLabel.textContent=speed.value+' mots/s';});
update();
})();
</script>
</body></html>
