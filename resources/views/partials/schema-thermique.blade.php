<svg viewBox="0 0 200 400" class="h-[400px] w-auto relative z-10" xmlns="http://www.w3.org/2000/svg">
                    <text x="100" y="12" text-anchor="middle" font-size="9" fill="#94a3b8" letter-spacing="3">AVANT</text>
                    <text x="100" y="397" text-anchor="middle" font-size="9" fill="#94a3b8" letter-spacing="3">ARRIÈRE</text>

                    <!-- Roues -->
                    <rect x="31" y="60"  width="15" height="40" rx="5" :class="z('wheels') ? 'zn zn-on' : 'zn'"/>
                    <rect x="154" y="60" width="15" height="40" rx="5" :class="z('wheels') ? 'zn zn-on' : 'zn'"/>
                    <rect x="31" y="290" width="15" height="40" rx="5" :class="z('wheels') ? 'zn zn-on' : 'zn'"/>
                    <rect x="154" y="290" width="15" height="40" rx="5" :class="z('wheels') ? 'zn zn-on' : 'zn'"/>

                    <!-- Rétroviseurs -->
                    <rect x="36" y="124"  width="10" height="14" rx="3" :class="z('mirrors') ? 'zn zn-on' : 'zn'"/>
                    <rect x="154" y="124" width="10" height="14" rx="3" :class="z('mirrors') ? 'zn zn-on' : 'zn'"/>

                    <!-- Carrosserie -->
                    <rect x="45" y="20" width="110" height="360" rx="45" :class="z('body') ? 'zn zn-on' : 'zn'"/>

                    <!-- Capot + compartiment moteur -->
                    <rect x="58" y="32" width="84" height="88" rx="20" :class="z('hood') ? 'zn zn-on' : 'zn'"/>
                    <circle cx="80" cy="62" r="8" :class="z('bay') ? 'zn zn-on' : 'zn'"/>
                    <circle cx="120" cy="62" r="8" :class="z('bay') ? 'zn zn-on' : 'zn'"/>
                    <rect x="86" y="80" width="28" height="22" rx="4" :class="z('bay') ? 'zn zn-on' : 'zn'"/>

                    <!-- Pare-brise / tableau de bord -->
                    <path d="M64 124 L136 124 L130 152 L70 152 Z" :class="z('dash') ? 'zn zn-on' : 'zn'"/>
                    <rect x="100" y="127" width="30" height="11" rx="2" :class="z('glove') ? 'zn zn-on' : 'zn'"/>

                    <!-- Habitacle + sièges -->
                    <rect x="62" y="156" width="76" height="104" rx="10" :class="z('cabin') ? 'zn zn-on' : 'zn'"/>
                    <rect x="68" y="166" width="28" height="34" rx="6" fill="rgba(148,163,184,.25)"/>
                    <rect x="104" y="166" width="28" height="34" rx="6" fill="rgba(148,163,184,.25)"/>
                    <rect x="68" y="208" width="28" height="34" rx="6" fill="rgba(148,163,184,.25)"/>
                    <rect x="104" y="208" width="28" height="34" rx="6" fill="rgba(148,163,184,.25)"/>

                    <!-- Lunette arrière + coffre -->
                    <path d="M70 264 L130 264 L136 290 L64 290 Z" class="zn"/>
                    <rect x="58" y="294" width="84" height="70" rx="18" :class="z('trunk') ? 'zn zn-on' : 'zn'"/>
                </svg>
