;(()=>{
const host=document.getElementById('tmchoice')
if(!host||host.shadowRoot)return
const root=host.attachShadow({mode:'open'})
root.innerHTML = `<style>
*{box-sizing:border-box}:host{display:block;container-type:inline-size;padding:10px 0 90px;color:var(--tm-ink);font:16px/1.7 var(--tm-sans)}
article,footer{width:min(762px,calc(100% - 30px));margin:auto}
article{border:1px solid var(--tm-border);border-radius:12px;background:#fffcf6;box-shadow:0 8px 26px #4229190a}
footer,.row{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
footer{font-size:14px}h2{font-family:var(--tm-serif)}a{color:#67401f;text-underline-offset:4px}.tag{font-size:14px;letter-spacing:.1em;color:#805431;display:flex;align-items:center;gap:9px}.tag:before{content:'';width:26px;height:1px;background:currentColor}section{padding:clamp(24px,5vw,44px) 7%;align-self:center}h2{font-size:clamp(23px,2vw,30px);margin:25px 0 4px;letter-spacing:.03em;outline:none}small,.hint{color:#725d49;font-size:14px}.row{font-size:14px;letter-spacing:.05em}.row b{color:#805322;letter-spacing:.15em}.track{display:flex;gap:6px;margin-top:12px}.track i{height:5px;flex:1;background:#ede2cf;border-radius:4px}.track .on,.primary{background:#422919}.grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin:24px 0 28px}button,.primary{font:inherit;color:inherit;border:0;cursor:pointer;background:transparent}button:focus-visible,a:focus-visible{outline:3px solid #ca8743;outline-offset:3px}.choice{border:1px solid #d8c7aa;border-radius:14px;min-height:86px;display:flex;align-items:center;text-align:left;padding:10px;gap:8px;font-weight:500}.choice:after{content:'';border:1px solid #c3ad89;width:17px;height:17px;flex:none;border-radius:50%;margin-left:auto}.choice[aria-pressed=true]{background:#fbf0d9;border-color:#976822;box-shadow:inset 0 0 0 1px #976822}.choice[aria-pressed=true]:after{content:'✓';text-align:center;color:white;background:#976822;font: bold 14px/18px sans-serif;border-color:#976822}@media(hover:hover){.choice:hover{background:#fff6e5;border-color:#bf914c}.primary:hover{filter:brightness(1.12)}}.choice svg{width:52px;flex:none}.actions{display:flex;gap:20px}.primary{color:white;background:#422919;border-radius:12px;display:block;text-align:center;text-decoration:none;padding:14px;font-weight:bold;letter-spacing:.08em;width:100%}.primary:disabled{background:#ece5d9;color:#796955;cursor:default}.back{flex:none;padding:10px 15px;text-decoration:underline;text-underline-offset:5px}footer{padding:22px 0;color:#684f36}.wide{grid-template-columns:1fr;gap:9px}.wide .choice{min-height:54px;padding:12px 20px}.price{font-size:21px;color:#895834;font-weight:bold}.note{display:block;font-size:13px;margin:12px 0 20px}.result p{margin:12px 0}.result .row{margin-top:12px}.result h2{margin-top:14px}.duration-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.duration-grid .choice{justify-content:space-between;padding:12px;min-height:56px}.booking-hint{font-size:13px;color:#725d49;line-height:1.6;text-align:center;margin:10px 0!important}@container(max-width:630px){.duration-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.duration-grid .choice{padding:10px 12px}}
@container(max-width:630px){section{padding:22px 5%}.choice svg{width:42px}.choice{font-size:15px}h2{font-size:21px;margin-top:18px}.grid{gap:9px;margin:18px 0}.choice{position:relative;flex-direction:column;justify-content:center;gap:3px;min-height:78px;padding:7px 2px}.choice:after{position:absolute;right:8px;top:8px;width:15px;height:15px;line-height:15px!important}.wide .choice{flex-direction:row;justify-content:space-between}.wide .choice:after{position:static}footer{font-size:12px;flex-wrap:wrap;gap:8px}.hint{font-size:13px}}
</style>

<article>
<section id="app" aria-live="polite"></section></article>
<footer><span>回答はこの画面内でのみ使用します。</span><a href="/temomi/temomi-menu/">メニュー・料金一覧</a></footer>
`

const app=root.querySelector('#app')
const torso='M19 8v9q0 4-11 6Q3 25 3 36v7M33 8v9q0 4 11 6q5 2 5 13v7M12 34v10M40 34v10'
const art=[
[torso+'M26 25v10',14,23],
['M10 6q8 17 2 27l-3 11M42 6q-8 17-2 27l3 11M26 10v21M13 35q13 4 26 0',26,29],
['M20 5q3 11-3 19l-5 7Q6 42 21 45l16 1q9 0 5-6l-11-8q-4-3-1-10l5-17M17 32q0 4 4 4',26,40],
['M16 44v-9C-4 5 36-4 39 17l4 8-5 1-1 7q0 3-8 2v9M26 23q-6-6-6 1q0 4 5 5',28,13],
['M16 21q-3 7 4 14l-2 10m7-9 1 9M20 34h6l4-9M16 22 7 11M29 24l9-8 5-10M16 11a5 5 0 1 0 10 0a5 5 0 1 0-10 0',23,26],
['M38 34A18 18 0 1 1 18 6Q12 32 38 34ZM36 6l2 7 7 2-7 2-2 7-2-7-7-2 7-2Z',45,27]]
function icon(i){let [d,x,y]=art[i];return `<svg aria-hidden="true" viewBox="0 0 52 52"><path d="${d}" fill="none" stroke="#724824" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round"/><circle cx="${x}" cy="${y}" r="8" fill="#d7a552" opacity=".32"/><circle cx="${x}" cy="${y}" r="4" fill="#b48537"/></svg>`}
const questions=['今、どこが気になりますか？','今日はどう過ごしましたか？','どんな施術がお好みですか？','お好みの力加減は？','ご希望の施術時間は？']
const options=[['首・肩','背中・腰','足裏・脚','頭・目まわり','全身の疲れ','気分を休めたい'],['デスクワークが多かった','長く歩いた・立っていた','運動や体を使う仕事をした','気を張る時間が長かった','特に決まったことはない'],['手でもみほぐしてほしい','ストレッチで伸ばしたい','オイルでゆったりほぐしたい','気になる部位を中心に','おまかせ'],['やさしく、弱めに','ほどよい強さで','しっかりめに','相談しながら決めたい'],['30分','45分','60分','90分','120分','150分','180分','210分','240分']]
let step=0,ans=Array(5).fill(null)
function render(focus=true){
if(step===5){result()}else{
app.innerHTML=`<div class="row"><b>STEP 0${step+1} / 05</b><span>${['気になる部位','今日の過ごし方','施術の好み','力加減','施術時間'][step]}</span></div><div class="track">${questions.map((q,i)=>'<i class="'+(i<=step?'on':'')+'"></i>').join('')}</div><h2 tabindex="-1">${questions[step]}</h2><div class="hint">${step===4?'着替えや受付の時間は含みません。':'もっとも近いものをひとつ選んでください。'}</div><div class="grid ${step?'wide':''} ${step===4?'duration-grid':''}">${options[step].map((t,i)=>`<button class="choice" aria-pressed="${ans[step]===i}" data-choice="${i}">${step?'':icon(i)}${t}</button>`).join('')}</div><div class="actions">${step?'<button class="back" data-action="back">戻る</button>':''}<button class="primary" ${ans[step]===null?'disabled':''} data-action="next">${step===4?'おすすめを見る':'次へ'}</button></div>`}
if(focus){app.querySelector('h2').focus({preventScroll:true});host.scrollIntoView({block:'start'})}}
function pick(i){ans[step]=i;app.querySelectorAll('.choice').forEach((b,k)=>b.setAttribute('aria-pressed',k===i));app.querySelector('.primary').disabled=false}
function back(){if(step>0){step--;render()}}
const courses=[
['ボディケア',[2910,3460,3920,6250,8340,10980,12960,14830,18020],'気になる部分を中心に、手でもみほぐす定番のコースです。'],
['ボディ＆フット',[3600,4040,4700,7120,9330,12630,15820,19220,21320],'足裏やふくらはぎのケアと、体のもみほぐしを一緒に受けられます。'],
['ドライヘッドスパ',[3600,4040],'頭を中心に、短い時間でゆっくりひと息つきたい方に向いています。'],
['ボディ＆ヘッド',[null,null,4700,7120,9330,12630,15820,19220,21320],'体のもみほぐしに加えて、首や肩から頭まで丁寧にほぐします。'],
['タイ古式マッサージ',[null,null,6900,10430,13730,17130,null,null,null],'畳の上で、ゆっくりとした圧とストレッチを組み合わせて全身を伸ばします。'],
['全身オイル',[null,null,9130,13530,17020,21340,25740,30300,34650],'オイルを使って、ゆったりと全身をほぐします。香りのないオイルも選べます。'],
['ボディ＆フット＆ヘッド',[null,null,5810,8120,10320,13400,16810,20100,22300],'もみほぐしに足裏と頭のケアを加えて、全身をまんべんなくケアできます。'],
['オイル美脚リンパ',[null,6930],'脚を中心にオイルでケアします。'],
['タイ古式＋フット＋ヘッド',[null,null,8450,11970,15270,18680,null,null,null],'ストレッチを含むタイ古式に、足と頭のケアを組み合わせます。']]
const generalBooking='https://online.peakmanager.com/ja/q2x0w1/home'
function supported(k,t){return Number.isFinite(courses[k][1][t])}
function match(a,day,b,pressure,t){
let head=t<2?2:3,k=[0,0,1,head,t<2?0:6,head][a],note=''
if(b===0)k=[0,0,1,t<2?0:3,0,0][a]
if(b===1)k=t>=2&&(a===2||a===3)?8:4
if(b===2){if(t>=2)k=5;else if(t===1&&a===2)k=7;else note='全身オイルは60分からのため、ご希望の時間と部位を優先しました。'}
if(b===3&&a===0&&t>=2)k=3
if(b===4){
 if(a===4||a===5){
  if(day===0||day===3)k=t>=2?3:a===5?head:0
  else if(day===1)k=1
  else if(day===2)k=t>=2&&pressure!==0?4:0
  else if(a===4&&t>=3&&pressure!==0)k=4
 }else if(a===0&&t>=2&&(day===0||day===3))k=3
 else if(a===1&&day===2&&t>=2&&pressure!==0)k=4
}
if(!supported(k,t)){note=courses[k][0]+'はご希望の時間に合うコースがないため、時間と部位を優先しました。';k=a===2?1:a===3?head:a===4||a===5?(t<2?0:6):0;if(!supported(k,t))k=0}
return {k,note}}
function result(){let [a,day,b,pressure,t]=ans,{k,note}=match(a,day,b,pressure,t),[name,prices,desc]=courses[k]

const force=['弱めでやさしくお願いします。','ほどよい強さでお願いします。','少しずつ強めて、途中で強さを確認してください。','力加減は相談しながら決めたいです。'][pressure]
const focus=k===7?(a<2?'上半身のみでお願いします。':'脚を中心にお願いします。'):k===2?'頭を中心にお願いします。':a<5?['首・肩','背中・腰','足裏・脚','頭','全身'][a]+'を中心にお願いします。':'ゆっくり休みたいです。'
const dayText=['デスクワークが多い一日でした。','今日は長く歩いたり立ったりしました。','今日はよく体を動かしました。','気を張る時間が長い一日でした。',''][day]
app.innerHTML=`<div class="result"><div class="tag">あなたにおすすめの施術</div><h2 tabindex="-1">${name}</h2><div class="price">${options[4][t]}　${Number.isFinite(prices[t])?prices[t].toLocaleString('ja-JP')+'円 <small>（通常料金の目安・税込）</small>':'<small>料金は予約画面で確認</small>'}</div>
<p>${note}${desc}</p><p class="hint">ご希望　${options[0][a]} ／ ${options[2][b]}</p><p><b>受付での伝え方</b><br>「${dayText}${focus}${force}」</p>
<small class="note">表示は通常料金の目安です。深夜料金はありません。大型連休の特別料金、指名料、開催中のクーポンにより異なる場合があります。予約画面の最新料金とコース内容をご確認ください。</small>
<a class="primary" href="${generalBooking}">WEB予約・空席確認へ　›</a><p class="booking-hint">予約画面で「${name} ${options[4][t]}」をお選びください。</p><div style="text-align:center;margin-top:12px"><a href="/temomi/temomi-${['body','foot','head','head','thai','oil','menu','oil','thai'][k]}/">施術の詳細を見る</a>　<a href="https://beauty.hotpepper.jp/kr/slnH000551855/coupon/" target="_blank" rel="noopener">クーポン一覧</a></div>
<div class="row"><button class="back" data-action="back">時間を変更</button><button class="back" data-action="reset">最初からやり直す</button></div></div>`}
app.addEventListener('click',e=>{
const b=e.target.closest('button')
if(!b||b.disabled)return
if(b.hasAttribute('data-choice'))return pick(Number(b.dataset.choice))
if(b.dataset.action==='back')return back()
if(b.dataset.action==='next'){if(step>=5||ans[step]===null)return;step++}
else if(b.dataset.action==='reset'){step=0;ans.fill(null)}
else return
render()
})
render(false)

})();