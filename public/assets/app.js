async function apiGet(url){
  const r = await fetch(url, { credentials: "same-origin" });
  const t = await r.text();
  try { return JSON.parse(t); }
  catch { return { ok:false, error:"Respuesta no es JSON", raw:t }; }
}

async function apiPost(url, formData){
  const r = await fetch(url, { method:"POST", body: formData, credentials:"same-origin" });
  const t = await r.text();
  try { return JSON.parse(t); }
  catch { return { ok:false, error:"Respuesta no es JSON", raw:t }; }
}

function escHtml(s){
  s = (s ?? "").toString();
  return s.replace(/[&<>"']/g, m => ({
    "&":"&amp;", "<":"&lt;", ">":"&gt;", '"':"&quot;", "'":"&#039;"
  }[m]));
}

function moneyCents(c){
  const v = Number(c||0)/100;
  return "$" + v.toFixed(2);
}
