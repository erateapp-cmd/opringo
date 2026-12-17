# Non-admin Laravel route inventory

Extracted from the supplied `routes/web.php`. The app should call these routes on the Laravel origin. `user_id` is added by the frontend API wrapper where the route expects it; exact controller validation should be checked before wiring routes whose payload is not yet known.

| Line | Method | Path | Middleware / notes |
|---:|---|---|---|
| 38 | GET | `/login/facebook/callback` |  |
| 39 | GET | `/auth/google/callback` |  auth/session protected |
| 40 | GET | `/login/facebook` |  |
| 41 | GET | `/login/google` |  |
| 43 | MATCH | `/pay/paystack/{amount}` | (auth auth/session protected |
| 44 | MATCH | `/paystack/response` | (auth auth/session protected |
| 46 | GET | `/paymentwall/{amount}` |  |
| 47 | GET | `/payment/success` |  |
| 48 | GET | `/payment/error` |  |
| 50 | POST | `/upload/video` |  |
| 51 | POST | `/upload/photo` |  |
| 52 | POST | `/user/photos/upload` | (auth auth/session protected |
| 55 | MATCH | `/` |  |
| 56 | MATCH | `/home` |  |
| 57 | MATCH | `/index` |  |
| 58 | MATCH | `/spotlight` | (auth auth/session protected |
| 59 | MATCH | `/policy` |  |
| 68 | MATCH | `/about/app` |  |
| 69 | MATCH | `/terms` |  |
| 70 | MATCH | `/child/safety` |  |
| 71 | MATCH | `/faqs` |  |
| 72 | MATCH | `/room/info/{slug}` |  |
| 73 | MATCH | `/flirt` |  |
| 74 | MATCH | `/help` |  |
| 76 | MATCH | `/report` |  |
| 77 | MATCH | `/user/login` |  |
| 78 | MATCH | `/user/change/password` |  |
| 79 | MATCH | `/user/members` |  |
| 80 | MATCH | `/user/register/{username?}` |  |
| 81 | MATCH | `/user/authenticate/{username?}` |  auth/session protected |
| 82 | MATCH | `/account/verify/{username?}` |  |
| 88 | MATCH | `/user/profile` | (auth auth/session protected |
| 89 | MATCH | `/exclusive/gallery` | (auth auth/session protected |
| 90 | MATCH | `/referral/program` | (auth auth/session protected |
| 91 | MATCH | `/view/user/profile/{slug}` | (auth auth/session protected |
| 92 | MATCH | `/user/wallet` | (auth auth/session protected |
| 93 | MATCH | `/user/hot` | (auth auth/session protected |
| 94 | MATCH | `/user/activity` | (auth auth/session protected |
| 95 | MATCH | `/save/web/device/token` | (auth auth/session protected |
| 96 | MATCH | `/available/packages` | (auth auth/session protected |
| 112 | MATCH | `/login/action` |  |
| 124 | MATCH | `/upload/avatar` |  |
| 125 | MATCH | `/account/logs` |  |
| 126 | MATCH | `/save/verify/otp` |  |
| 127 | MATCH | `/verify/otp` |  |
| 128 | MATCH | `/reset/password` |  |
| 129 | MATCH | `/privatize/profile/{decision?}` |  |
| 130 | MATCH | `/add/to/friend` |  |
| 131 | MATCH | `/request/permission/to/view/profile` |  |
| 133 | MATCH | `/grant/permission/to/view/profile` |  |
| 135 | MATCH | `/change/password` |  |
| 136 | MATCH | `/update/my/locations` |  |
| 137 | MATCH | `/upload/my/identity` |  |
| 140 | MATCH | `/share/point` | (cors |
| 141 | MATCH | `/save/profile` | (cors |
| 142 | MATCH | `/save/gender` | (cors |
| 143 | MATCH | `/save/bio` | (cors |
| 144 | MATCH | `/save/interested_in` | (cors |
| 145 | MATCH | `/profile` | (cors |
| 146 | MATCH | `/register` | (cors |
| 148 | MATCH | `/check/register` | (cors |
| 149 | MATCH | `/count/download` | (cors |
| 150 | MATCH | `/verify/email` | (cors |
| 151 | MATCH | `/verify/otp/email` | (cors |
| 152 | MATCH | `/verify/phone/username` | (cors |
| 153 | MATCH | `/block/user` | (cors |
| 154 | MATCH | `/report/user` | (cors |
| 155 | MATCH | `/check/block/status` | (cors |
| 156 | MATCH | `/login` | (cors |
| 158 | MATCH | `/gifts/send` | (cors |
| 160 | MATCH | `/new/message` |  |
| 164 | POST | `/chat/access` |  |
| 168 | POST | `/chat/upload-image` | (auth auth/session protected |
| 169 | MATCH | `/see/message` | (cors |
| 170 | MATCH | `/delete/message` | (cors |
| 171 | MATCH | `/change/for/view` | (cors |
| 172 | MATCH | `/members` | (cors |
| 173 | MATCH | `/messages` | (cors |
| 174 | MATCH | `/conversations` | (cors |
| 175 | MATCH | `/wallet/history` | (cors |
| 176 | MATCH | `/upload/payment/proof` | (cors |
| 178 | MATCH | `/request/withdrawal` | (cors |
| 179 | MATCH | `/apply/withdrawal` | (cors |
| 180 | MATCH | `/fund/wallet` | (cors |
| 181 | MATCH | `/charge/wallet` | (cors |
| 182 | MATCH | `/approve/withdrawal` | (cors |
| 184 | MATCH | `/fund/transfer` | (cors |
| 185 | MATCH | `/delete/my/account` |  |
| 187 | MATCH | `/vip/packages` | (cors |
| 188 | MATCH | `/activate/vip/package` | (cors |
| 189 | MATCH | `/get/active/vip/plan` | (cors |
| 191 | MATCH | `/withdrawal/history` | (cors |
| 192 | MATCH | `/save/story` | (cors |
| 193 | MATCH | `/save/video/story` | (cors |
| 194 | MATCH | `/fetch/stories` | (cors |
| 195 | MATCH | `/new/story/like` | (cors |
| 196 | MATCH | `/new/story/view` | (cors |
| 197 | MATCH | `/fetch/video/stories` | (cors |
| 198 | MATCH | `/live/stories` | (cors |
| 199 | MATCH | `/new/story/view` | (cors |
| 201 | MATCH | `/save/bank` | (cors |
| 202 | MATCH | `/fetch/bank` | (cors |
| 203 | MATCH | `/save/vip/sub` | (cors |
| 205 | MATCH | `/check/if/can/view/profile` | (cors |
| 206 | MATCH | `/check/affordability` | (cors |
| 207 | MATCH | `/pay/to/view/profile` | (cors |
| 209 | MATCH | `/pay/to/send/photo` | (cors |
| 211 | MATCH | `/get/paystack/reference` |  |
| 212 | MATCH | `/verify/paystack/reference/and/fund` |  |
| 214 | MATCH | `/load/video` |  |
| 233 | MATCH | `/fund/my/wallet` |  |
| 247 | MATCH | `/set/device/token` |  |
| 266 | MATCH | `/notify/live/chat` |  |
| 286 | MATCH | `/send/notification` | (cors |
| 288 | MATCH | `/add/gallery` | (cors |
| 289 | MATCH | `/delete/gallery` | (cors |
| 290 | MATCH | `/my/gallery` | (cors |
| 291 | MATCH | `/profile/gallery` | (cors |
| 293 | MATCH | `/save/preferences` | (cors |
| 295 | MATCH | `/save/group` | (cors |
| 296 | MATCH | `/join/group` | (cors |
| 297 | MATCH | `/group/members` | (cors |
| 298 | MATCH | `/airtime/giveaways` | (cors |
| 299 | MATCH | `/claim/airtime/giveaway` | (cors |
| 300 | MATCH | `/claim-giveaway` | (cors |
| 301 | MATCH | `/pay/for/group/entrance` | (cors |
| 302 | MATCH | `/join/and/activate` | (cors |
| 303 | MATCH | `/leave/group` | (cors |
| 304 | MATCH | `/save/group/banner` | (cors |
| 305 | MATCH | `/delete/group` | (cors |
| 306 | MATCH | `/groups` | (cors |
| 307 | MATCH | `/membership/status` | (cors |
| 308 | MATCH | `/accept/membership` | (cors |
| 310 | POST | `/last/seen` |  |
| 314 | GET | `/logout` |  |