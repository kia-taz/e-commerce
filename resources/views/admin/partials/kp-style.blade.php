<style>
.kp .hd{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:20px}
.kp h1{margin:0 0 4px;font-size:28px;font-weight:700}
.kp .sub2{color:#5a6682;font-size:14px;margin:0}
.kp .btn{background:#2f6fed;color:#fff;border:0;border-radius:8px;padding:11px 18px;font-size:14px;font-weight:500;font-family:inherit}
.kp .btn.o{background:#fff;color:#2457c5;border:1px solid #cfdcf7}
.kp .st{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-bottom:20px}
.kp .sc{display:flex;gap:14px;align-items:flex-start}
.kp .ico{width:44px;height:44px;border-radius:50%;background:#e6efff;display:flex;align-items:center;justify-content:center;flex:none}
.kp .sc small{font-size:13px;color:#3a4660;display:block}
.kp .sc b{font-size:26px;display:block;margin:6px 0 4px}
.kp .sc span{font-size:12px;color:#5a6682}
.kp .up{color:#16803c!important}
.kp .dn{color:#c62828!important}
.kp .c{background:#fff;border:1px solid #e6ecf7;border-radius:12px;padding:18px;margin-bottom:20px}
.kp .cols{display:grid;grid-template-columns:minmax(0,1fr) 290px;gap:20px;align-items:start}
.kp .c h3{margin:0;font-size:16px;font-weight:700}
.kp .ch{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.kp .ch a{font-size:12px;color:#2457c5;text-decoration:none}
.kp .fl{display:flex;gap:12px;margin-bottom:16px}
.kp .fl div{border:1px solid #d9e2f5;border-radius:8px;padding:0 14px;height:38px;display:flex;align-items:center;gap:8px;font-size:13px;color:#5a6682;background:#fff;white-space:nowrap}
.kp .fl .s{flex:1}
.kp .tw{overflow-x:auto}
.kp table{width:100%;border-collapse:collapse;font-size:13px}
.kp th{text-align:left;font-size:13px;font-weight:600;padding:13px 10px;background:#f3f6fc}
.kp td{padding:12px 10px;border-top:1px solid #eef2fa;white-space:nowrap}
.kp .pc{display:flex;align-items:center;gap:12px}
.kp .pc small{display:block;color:#5a6682;font-size:11px;margin-top:4px}
.kp .t{display:inline-block;padding:3px 12px;border-radius:99px;font-size:12px;border:1px solid transparent}
.kp .ok{background:#e4f7ea;color:#1a7f3c;border-color:#c7ecd3}
.kp .wn{background:#fff3d6;color:#8a5a00;border-color:#f5e2b0}
.kp .bl{background:#e4edff;color:#2457c5;border-color:#cddcfb}
.kp .pu{background:#efe6ff;color:#5b34b0;border-color:#dccaf8}
.kp .rd{background:#fde6e6;color:#b42323;border-color:#f7caca}
.kp .gy{background:#eef1f6;color:#3a4660;border-color:#dfe5ef}
.kp .li{display:flex;align-items:center;gap:12px;padding:11px 0;border-bottom:1px solid #eef2fa;font-size:13px}
.kp .li:last-child{border:0}
.kp .li em{margin-left:auto;font-style:normal;color:#3a4660}
.kp .pg{display:flex;justify-content:space-between;align-items:center;margin-top:16px;font-size:12px;color:#3a4660}
.kp .pg i{font-style:normal;display:inline-block;min-width:28px;height:28px;line-height:28px;text-align:center;border:1px solid #d9e2f5;border-radius:6px;margin-left:6px}
.kp .pg i.on{background:#2f6fed;color:#fff;border-color:#2f6fed}
.kp .tip{background:#eaf1ff;border-color:#d6e3fb}
.kp .tip p{margin:8px 0 0;font-size:12px;line-height:1.7;color:#3a4660}
.kp input,.kp select,.kp textarea{width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #d9e2f5;border-radius:8px;font-size:13px;margin:6px 0 14px;font-family:inherit}
.kp label{font-size:13px;font-weight:600}
.kp .dz{border:2px dashed #b9c7e6;border-radius:10px;padding:22px;text-align:center;color:#5a6682;font-size:13px;margin-bottom:12px}
.kp .gl{display:flex;gap:10px}
.kp .r{display:flex;justify-content:space-between;font-size:13px;padding:6px 0}
.kp .sh{display:flex;align-items:center;gap:12px}
.kp .sh small{font-size:13px;color:#3a4660;line-height:1.3}
.kp .sv{display:block;font-size:clamp(16px,9cqw,24px);font-weight:700;margin:14px 0 4px;white-space:nowrap}
.kp .stn{display:block;font-size:12px;color:#5a6682;line-height:1.5}
.kp .cols{grid-template-columns:minmax(0,1fr) 280px}
.kp .g2c{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:20px}
.kp .g2b{display:grid;grid-template-columns:minmax(0,2.6fr) minmax(0,1fr);gap:20px}
.kp .g2c>.c,.kp .g2b>.c{margin-bottom:20px}
.kp{color:#14213d}
@@media(max-width:1000px){.kp .cols,.kp .g2c,.kp .g2b{grid-template-columns:1fr}.kp .st{grid-template-columns:1fr 1fr}}
.kp .st>.c{container-type:inline-size}
.kp .fl{flex-wrap:wrap}
.kp .fl .s{flex:1 1 220px;min-width:180px;max-width:100%}
.kp .fl .s input{flex:1;min-width:0;width:auto;border:0;margin:0;padding:0;height:34px;outline:0;background:transparent;font-size:13px;color:#14213d}
.kp .fl select{width:auto;max-width:100%;flex:0 1 auto;height:38px;margin:0;padding:0 12px;border:1px solid #d9e2f5;border-radius:8px;font-size:13px;color:#5a6682;background:#fff;cursor:pointer}
.kp .fl .rs{display:flex;align-items:center;gap:8px;height:38px;padding:0 14px;border:1px solid #d9e2f5;border-radius:8px;background:#fff;font:inherit;font-size:13px;color:#5a6682;cursor:pointer}
.kp .fl .rs:hover,.kp .fl select:hover{border-color:#2f6fed}
.kp .lk{background:none;border:0;padding:0;font:inherit;font-size:13px;color:#2457c5;cursor:pointer;text-decoration:none}
.kp .lk:hover{text-decoration:underline}.kp .lk.dg{color:#c62828}
.kp .inl{display:inline;margin:0}
.kp .kp-flash{border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:13px}
.kp .kp-flash.ok{background:#e4f7ea;color:#1a7f3c}.kp .kp-flash.er{background:#fde6e6;color:#b42323}
.kp .kp-flash ul{margin:6px 0 0;padding-left:18px}
.kp .fl .btn{height:38px;padding:0 14px;font-size:13px}
.kp .li a,.kp .li{color:inherit}
.kp code{background:#eef2fa;border-radius:4px;padding:1px 5px;font-size:12px}
</style>
