@props(['kind' => 'giza', 'label' => null])
{{-- Illustrated stand-in for a photo, from the approved design. Used wherever an image has not been uploaded yet. --}}
@php
    $kinds = ['giza', 'luxor', 'aswan', 'felucca', 'redsea', 'sharm', 'siwa', 'alex', 'whitedesert', 'balloon', 'camel', 'cairo', 'dive', 'dinner', 'quad', 'culture'];
    $kind = in_array($kind, $kinds, true) ? $kind : 'giza';
@endphp
<div {{ $attributes->merge(['class' => 'scene absolute inset-0 overflow-hidden bg-[#C98A55]']) }} @if ($label) role="img" aria-label="{{ $label }}" @endif>
<svg aria-hidden="true" width="100%" height="100%" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" class="block h-full w-full">
@if ($kind === 'giza')
<rect width="400" height="300" fill="url(#p-gz)"></rect>
<circle cx="305" cy="178" r="24" fill="#FBE5B6" opacity=".92"></circle>
<path d="M0 205 Q120 185 220 200 T400 196 V300 H0Z" fill="#C3814F"></path>
<polygon points="128,78 246,214 10,214" fill="#5E3B25"></polygon><polygon points="128,78 246,214 150,214" fill="#83552F"></polygon>
<polygon points="262,126 338,214 186,214" fill="#4C2F1E"></polygon><polygon points="262,126 338,214 276,214" fill="#6A4227"></polygon>
<polygon points="345,166 382,214 308,214" fill="#3E2618"></polygon>
<path d="M0 212 Q200 196 400 214 V300 H0Z" fill="#3A2417"></path><path d="M0 252 Q160 228 400 262 V300 H0Z" fill="#24160D"></path>
@endif
@if ($kind === 'luxor')
<rect width="400" height="300" fill="url(#p-lx)"></rect>
<circle cx="200" cy="150" r="40" fill="#FBE0A8" opacity=".7"></circle>
<polygon points="40,60 50,60 56,226 34,226" fill="#3E2517"></polygon><polygon points="40,60 45,48 50,60" fill="#3E2517"></polygon>
<rect x="78" y="112" width="300" height="16" fill="#3E2517"></rect>
<g fill="#4A2D1C"><rect x="84" y="126" width="22" height="104"></rect><rect x="126" y="126" width="22" height="104"></rect><rect x="168" y="126" width="22" height="104"></rect><rect x="210" y="126" width="22" height="104"></rect><rect x="252" y="126" width="22" height="104"></rect><rect x="294" y="126" width="22" height="104"></rect><rect x="336" y="126" width="22" height="104"></rect></g>
<g fill="#5E3A23"><rect x="80" y="120" width="30" height="8"></rect><rect x="122" y="120" width="30" height="8"></rect><rect x="164" y="120" width="30" height="8"></rect><rect x="206" y="120" width="30" height="8"></rect><rect x="248" y="120" width="30" height="8"></rect><rect x="290" y="120" width="30" height="8"></rect><rect x="332" y="120" width="30" height="8"></rect></g>
<path d="M0 226 H400 V300 H0Z" fill="#2B1A10"></path><path d="M0 258 Q200 244 400 262 V300 H0Z" fill="#1E120A"></path>
@endif
@if ($kind === 'aswan')
<rect width="400" height="300" fill="url(#p-as)"></rect>
<path d="M0 170 Q60 140 120 160 Q190 130 260 158 Q330 140 400 164 V200 H0Z" fill="#B97F55"></path>
<path d="M0 182 Q100 168 200 180 T400 178 V200 H0Z" fill="#8D5A3B"></path>
<rect y="196" width="400" height="104" fill="url(#p-nile)"></rect>
<path d="M30 230h60M120 252h90M250 236h70M60 276h110" stroke="#9FD0C8" stroke-width="1.5" opacity=".5"></path>
<g transform="translate(150 110)"><path d="M48 0 L52 0 L54 96 L44 96Z" fill="#3A2A20"></path><path d="M50 4 Q96 60 100 92 L50 92Z" fill="#FBF3E6"></path><path d="M10 96 H96 Q92 112 70 114 H26 Q12 112 10 96Z" fill="#2C2017"></path></g>
<g color="#24412F" fill="#24412F"><use href="#p-palm" x="318" y="108" width="40" height="92"></use><use href="#p-palm" x="348" y="120" width="34" height="80"></use><use href="#p-palm" x="8" y="118" width="36" height="82"></use></g>
@endif
@if ($kind === 'felucca')
<rect width="400" height="300" fill="url(#p-cm)"></rect>
<circle cx="90" cy="150" r="30" fill="#FCE7BB" opacity=".85"></circle>
<path d="M0 176 Q120 160 230 174 T400 170 V190 H0Z" fill="#7A4B32"></path>
<rect y="186" width="400" height="114" fill="#C67845"></rect><rect y="186" width="400" height="114" fill="url(#p-nile)" opacity=".75"></rect>
<g transform="translate(190 60)"><rect x="58" y="0" width="4" height="138" fill="#2A1C14"></rect><path d="M60 6 Q130 80 140 132 L60 132Z" fill="#F7EBD8"></path><path d="M60 22 L10 132 H58Z" fill="#E9D8BE"></path><path d="M0 138 H150 Q144 156 116 158 H30 Q8 156 0 138Z" fill="#24180F"></path></g>
<path d="M200 228 h120 M220 250 h80" stroke="#F7D9A7" stroke-width="2" opacity=".45"></path>
@endif
@if ($kind === 'redsea')
<rect width="400" height="300" fill="url(#p-rs)"></rect>
<g fill="#FFFFFF" opacity=".08"><polygon points="80,0 120,0 60,300 20,300"></polygon><polygon points="200,0 230,0 210,300 160,300"></polygon><polygon points="300,0 340,0 380,300 320,300"></polygon></g>
<g fill="#F4C542"><ellipse cx="120" cy="110" rx="9" ry="4"></ellipse><ellipse cx="140" cy="122" rx="7" ry="3"></ellipse><ellipse cx="270" cy="90" rx="9" ry="4"></ellipse><ellipse cx="290" cy="100" rx="6" ry="3"></ellipse></g>
<path d="M0 250 Q40 200 70 240 Q90 190 120 236 Q150 210 170 250 Q200 214 240 246 Q280 200 320 244 Q350 210 400 238 V300 H0Z" fill="#E07F5E"></path>
<path d="M0 270 Q60 240 120 268 Q180 238 250 270 Q320 244 400 266 V300 H0Z" fill="#C85A6A"></path>
<path d="M60 250 q-6 -30 4 -44 M66 222 q10 -8 14 -20 M300 244 q0 -26 10 -40 M306 222 q-12 -6 -16 -18" stroke="#F2B46A" stroke-width="5" fill="none" stroke-linecap="round"></path>
@endif
@if ($kind === 'sharm')
<rect width="400" height="300" fill="url(#p-sh)"></rect>
<polygon points="0,170 40,110 70,140 110,80 150,130 190,96 240,150 290,90 330,128 370,100 400,130 400,180 0,180" fill="#A5614A"></polygon>
<polygon points="0,180 60,140 120,168 180,132 250,172 320,140 400,170 400,186 0,186" fill="#7C4334"></polygon>
<rect y="184" width="400" height="70" fill="#1C8193"></rect><rect y="206" width="400" height="48" fill="#11607A"></rect>
<path d="M0 250 Q200 236 400 252 V300 H0Z" fill="#EAD5A9"></path>
<path d="M40 200h50M160 214h80M290 198h60" stroke="#BFE7EA" stroke-width="1.5" opacity=".55"></path>
@endif
@if ($kind === 'siwa')
<rect width="400" height="300" fill="url(#p-sw)"></rect>
<g fill="#B68559"><polygon points="150,170 170,118 196,124 206,96 236,104 246,132 268,136 284,170"></polygon></g>
<g fill="#7F5634"><rect x="186" y="134" width="6" height="8"></rect><rect x="214" y="116" width="6" height="8"></rect><rect x="240" y="146" width="6" height="8"></rect><rect x="166" y="150" width="5" height="7"></rect></g>
<rect y="170" width="400" height="130" fill="#C4DEDA"></rect>
<polygon points="150,170 170,222 196,216 206,244 236,236 246,208 268,204 284,170" fill="#B68559" opacity=".35"></polygon>
<path d="M0 260 Q200 246 400 262 V300 H0Z" fill="#F1ECE2"></path>
<g color="#2E4A33" fill="#2E4A33"><use href="#p-palm" x="20" y="90" width="44" height="96"></use><use href="#p-palm" x="60" y="110" width="36" height="76"></use><use href="#p-palm" x="320" y="86" width="46" height="100"></use><use href="#p-palm" x="356" y="112" width="34" height="74"></use></g>
@endif
@if ($kind === 'alex')
<rect width="400" height="300" fill="url(#p-al)"></rect>
<g fill="#E4D0A6"><rect x="200" y="122" width="120" height="70"></rect><rect x="236" y="88" width="48" height="40"></rect><rect x="252" y="60" width="16" height="30"></rect><rect x="186" y="104" width="22" height="88"></rect><rect x="312" y="104" width="22" height="88"></rect></g>
<g fill="#C3AA7E"><rect x="284" y="88" width="10" height="40"></rect><rect x="320" y="122" width="14" height="70"></rect></g>
<rect y="186" width="400" height="114" fill="#2E7FA6"></rect><rect y="226" width="400" height="74" fill="#1F5A7A"></rect>
<path d="M0 290 Q140 240 400 250" stroke="#F4E6CB" stroke-width="6" fill="none"></path>
<path d="M40 206h60M130 214h50M350 208h40" stroke="#D3EEF5" stroke-width="1.5" opacity=".6"></path>
@endif
@if ($kind === 'whitedesert')
<rect width="400" height="300" fill="url(#p-wd)"></rect>
<g fill="#FFFFFF"><circle cx="40" cy="30" r="1.2"></circle><circle cx="90" cy="60" r="1"></circle><circle cx="140" cy="22" r="1.4"></circle><circle cx="210" cy="48" r="1"></circle><circle cx="260" cy="18" r="1.2"></circle><circle cx="320" cy="56" r="1"></circle><circle cx="370" cy="28" r="1.4"></circle><circle cx="180" cy="90" r=".9"></circle><circle cx="60" cy="110" r=".9"></circle><circle cx="340" cy="104" r=".9"></circle></g>
<circle cx="330" cy="70" r="16" fill="#F4F1E6" opacity=".9"></circle>
<path d="M0 230 Q200 210 400 232 V300 H0Z" fill="#B7AD96"></path>
<g><ellipse cx="110" cy="166" rx="56" ry="26" fill="#EEE9DD"></ellipse><path d="M92 178 Q96 210 84 234 H136 Q124 210 128 178Z" fill="#D9D1C0"></path><ellipse cx="110" cy="160" rx="50" ry="16" fill="#FBF8F0"></ellipse></g>
<g><ellipse cx="282" cy="188" rx="40" ry="18" fill="#E6E0D2"></ellipse><path d="M270 196 Q274 220 264 236 H302 Q292 220 296 196Z" fill="#CFC7B4"></path></g>
<path d="M0 262 Q200 248 400 266 V300 H0Z" fill="#8F846D"></path>
@endif
@if ($kind === 'balloon')
<rect width="400" height="300" fill="url(#p-bl)"></rect>
<path d="M0 214 Q60 170 130 196 Q200 160 280 192 Q340 168 400 190 V240 H0Z" fill="#BB8962"></path>
<rect y="232" width="400" height="68" fill="#6C874A"></rect><path d="M0 262 H400 V300 H0Z" fill="#55703A"></path>
<g><ellipse cx="110" cy="74" rx="34" ry="38" fill="#D4553A"></ellipse><ellipse cx="110" cy="74" rx="12" ry="38" fill="#E8A33D"></ellipse><path d="M84 98 L104 124 M136 98 L116 124" stroke="#3A2417" stroke-width="1"></path><rect x="104" y="124" width="12" height="10" fill="#3A2417"></rect></g>
<g transform="translate(240 76) scale(.7)"><ellipse cx="0" cy="34" rx="34" ry="38" fill="#2F6F8F"></ellipse><ellipse cx="0" cy="34" rx="12" ry="38" fill="#F2D28C"></ellipse><rect x="-6" y="80" width="12" height="10" fill="#3A2417"></rect></g>
<g transform="translate(330 40) scale(.45)"><ellipse cx="0" cy="34" rx="34" ry="38" fill="#E8A33D"></ellipse><rect x="-6" y="80" width="12" height="10" fill="#3A2417"></rect></g>
<g transform="translate(40 120) scale(.38)"><ellipse cx="0" cy="34" rx="34" ry="38" fill="#B8462F"></ellipse><rect x="-6" y="80" width="12" height="10" fill="#3A2417"></rect></g>
@endif
@if ($kind === 'camel')
<rect width="400" height="300" fill="url(#p-cm)"></rect>
<circle cx="300" cy="140" r="34" fill="#FBE4B2" opacity=".85"></circle>
<polygon points="330,120 370,170 290,170" fill="#B26D45" opacity=".7"></polygon>
<path d="M0 180 Q100 150 200 178 T400 170 V300 H0Z" fill="#D9934F"></path>
<path d="M0 214 Q140 186 280 210 T400 206 V300 H0Z" fill="#B66E38"></path>
<g color="#2A1810" fill="#2A1810"><use href="#p-camel" x="60" y="168" width="52" height="44"></use><use href="#p-camel" x="118" y="172" width="46" height="40"></use><use href="#p-camel" x="168" y="176" width="40" height="36"></use></g>
<path d="M0 250 Q200 230 400 256 V300 H0Z" fill="#8A4E26"></path>
@endif
@if ($kind === 'cairo')
<rect width="400" height="300" fill="url(#p-ca)"></rect>
<circle cx="90" cy="200" r="22" fill="#F8D7A0" opacity=".8"></circle>
<g fill="#2A1C2C"><rect x="40" y="90" width="8" height="140"></rect><polygon points="40,90 44,72 48,90"></polygon><rect x="37" y="130" width="14" height="5"></rect>
<path d="M70 230 V180 a40 40 0 0 1 80 0 V230Z"></path><rect x="108" y="128" width="4" height="14"></rect>
<rect x="166" y="70" width="9" height="160"></rect><polygon points="166,70 170,50 175,70"></polygon><rect x="163" y="120" width="15" height="5"></rect>
<path d="M190 230 V200 a30 30 0 0 1 60 0 V230Z"></path>
<rect x="262" y="110" width="7" height="120"></rect><polygon points="262,110 265,94 269,110"></polygon>
<path d="M280 230 V190 a34 34 0 0 1 68 0 V230Z"></path><rect x="356" y="100" width="8" height="130"></rect><polygon points="356,100 360,82 364,100"></polygon></g>
<path d="M0 226 H400 V300 H0Z" fill="#1E1420"></path>
@endif
@if ($kind === 'dive')
<rect width="400" height="300" fill="url(#p-dv)"></rect>
<g fill="#FFFFFF" opacity=".08"><polygon points="140,0 180,0 120,300 80,300"></polygon><polygon points="260,0 290,0 300,300 250,300"></polygon></g>
<g fill="none" stroke="#CDEFF5" stroke-width="1.2" opacity=".7"><circle cx="230" cy="60" r="4"></circle><circle cx="236" cy="40" r="3"></circle><circle cx="228" cy="22" r="2"></circle></g>
<g fill="#0A1E2C" transform="translate(150 96) rotate(-12)"><ellipse cx="50" cy="20" rx="40" ry="11"></ellipse><circle cx="96" cy="16" r="10"></circle><path d="M10 20 L-26 6 L-30 20 L-26 32Z"></path><rect x="34" y="4" width="36" height="8" rx="4" fill="#E8A33D"></rect></g>
<path d="M0 262 Q80 226 150 258 Q230 224 300 256 Q350 236 400 250 V300 H0Z" fill="#B85A63"></path>
<path d="M0 280 Q120 256 240 280 T400 276 V300 H0Z" fill="#E08B5A"></path>
@endif
@if ($kind === 'dinner')
<rect width="400" height="300" fill="url(#p-dn)"></rect>
<g fill="#20203A"><rect x="0" y="120" width="40" height="70"></rect><rect x="40" y="96" width="24" height="94"></rect><rect x="70" y="130" width="50" height="60"></rect><rect x="250" y="110" width="40" height="80"></rect><rect x="296" y="84" width="20" height="106"></rect><rect x="320" y="126" width="80" height="64"></rect></g>
<g fill="#F7C96B"><rect x="8" y="134" width="4" height="4"></rect><rect x="48" y="110" width="4" height="4"></rect><rect x="84" y="146" width="4" height="4"></rect><rect x="262" y="124" width="4" height="4"></rect><rect x="302" y="100" width="4" height="4"></rect><rect x="340" y="140" width="4" height="4"></rect></g>
<rect y="190" width="400" height="110" fill="#141A32"></rect>
<g><path d="M90 196 H310 L296 222 H104Z" fill="#F5EEE2"></path><rect x="120" y="178" width="160" height="18" fill="#EDE2CF"></rect><g fill="#F7C96B"><rect x="130" y="183" width="10" height="7"></rect><rect x="150" y="183" width="10" height="7"></rect><rect x="170" y="183" width="10" height="7"></rect><rect x="190" y="183" width="10" height="7"></rect><rect x="210" y="183" width="10" height="7"></rect><rect x="230" y="183" width="10" height="7"></rect><rect x="250" y="183" width="10" height="7"></rect></g></g>
<path d="M120 236h10M160 244h14M200 236h12M240 248h10M270 238h12" stroke="#F7C96B" stroke-width="2" opacity=".6"></path>
@endif
@if ($kind === 'quad')
<rect width="400" height="300" fill="url(#p-cm)"></rect>
<path d="M0 150 Q120 110 240 146 T400 136 V300 H0Z" fill="#E1A35F"></path>
<path d="M0 190 Q100 160 220 192 T400 180 V300 H0Z" fill="#C9833F"></path>
<path d="M40 300 Q160 220 380 200" stroke="#8E5326" stroke-width="3" fill="none" stroke-dasharray="6 6"></path><path d="M70 300 Q180 228 390 210" stroke="#8E5326" stroke-width="3" fill="none" stroke-dasharray="6 6"></path>
<g fill="#2A1810" transform="translate(250 176)"><rect x="0" y="8" width="40" height="10" rx="3"></rect><circle cx="6" cy="22" r="7"></circle><circle cx="34" cy="22" r="7"></circle><rect x="16" y="-8" width="10" height="16" rx="4"></rect><circle cx="21" cy="-12" r="5"></circle></g>
@endif
@if ($kind === 'culture')
<rect width="400" height="300" fill="url(#p-cu)"></rect>
<g stroke="#C79A57" stroke-width="1"><path d="M70 0v60M160 0v40M250 0v74M330 0v50"></path></g>
<g><path d="M56 60 h28 l8 30 -22 30 -22 -30Z" fill="#E8A33D"></path><path d="M146 40 h28 l8 30 -22 30 -22 -30Z" fill="#2F8F8A"></path><path d="M236 74 h28 l8 30 -22 30 -22 -30Z" fill="#D4553A"></path><path d="M316 50 h28 l8 30 -22 30 -22 -30Z" fill="#F2D28C"></path></g>
<g fill="#FCE3A6" opacity=".25"><circle cx="70" cy="92" r="40"></circle><circle cx="160" cy="72" r="40"></circle><circle cx="250" cy="106" r="40"></circle><circle cx="330" cy="82" r="40"></circle></g>
<path d="M0 220 H400 V300 H0Z" fill="#1E100A"></path>
<g fill="#7A4A2C"><rect x="30" y="200" width="70" height="24" rx="4"></rect><rect x="150" y="196" width="90" height="28" rx="4"></rect><rect x="290" y="202" width="80" height="22" rx="4"></rect></g>
@endif
</svg>
</div>
