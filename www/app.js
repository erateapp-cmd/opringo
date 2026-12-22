/* Opringo standalone client. Set API_BASE to the Laravel origin (no trailing slash). */
const API_BASE = localStorage.getItem('opringo_api_base') || 'https://opringo.COM';
const state={userId:localStorage.getItem('opringo_user_id'),user:JSON.parse(localStorage.getItem('opringo_user')||'null'),page:'home',activeChat:null};
const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
const endpoint={login:'/login/action',register:'/register/action',profile:'/profile',members:'/members',conversations:'/conversations',messages:'/messages',sendMessage:'/new/message',stories:'/fetch/stories',saveStory:'/save/story',likeStory:'/new/story/like',viewStory:'/new/story/view',wallet:'/wallet/history',fund:'/fund/wallet',withdraw:'/request/withdrawal',vip:'/vip/packages',activateVip:'/activate/vip/package',gallery:'/my/gallery',groups:'/groups',friend:'/add/to/friend',saveProfile:'/save/profile',saveBio:'/save/bio',saveGender:'/save/gender',saveInterest:'/save/interested_in',changePassword:'/change/password',deleteAccount:'/delete/my/account',logout:'/logout',aiEvent:'/ai-engagement/event',aiReply:'/ai-engagement/reply',aiPreferences:'/ai-engagement/preferences'};
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
function toast(msg){const t=$('#toast');t.textContent=msg;t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2600)}
function url(path){return API_BASE.replace(/\/$/,'')+path}
async function api(path,data={},method='POST'){
    const body={...data};
    if(state.userId&&!('user_id'in body))body.user_id=state.userId;
    const opts={method,credentials:'include',headers:{Accept:'application/json'}};
    let requestUrl=url(path);
    if(method==='GET'){
        const query=new URLSearchParams(body).toString();
        if(query)requestUrl+='?'+query;
    }else{
        opts.headers['Content-Type']='application/json';
        opts.body=JSON.stringify(body);
    }
    let res;
    try{res=await fetch(requestUrl,opts)}
    catch(e){throw new Error('Cannot reach the server. Check API_BASE and CORS configuration.')}
    const raw=await res.text();
    let json;
    try{json=JSON.parse(raw)}
    catch{throw new Error(`Server returned a non-JSON response (${res.status}). Check the endpoint and Laravel errors.`)}
    if(!res.ok)throw new Error(json.message||`Request failed (${res.status})`);
    return json;
}

// AI engagement helpers. Request field names should match AIEngagementController.
async function trackAIEvent(event, details = {}) {
    if (!state.userId) return null;
    try {
        return await api(endpoint.aiEvent, { event, ...details });
    } catch (error) {
        // Engagement tracking should never interrupt the user's normal action.
        console.warn('AI engagement event failed:', error.message);
        return null;
    }
}

async function requestAIReply(data = {}) {
    try {
        return await api(endpoint.aiReply, data);
    } catch (error) {
        toast(error.message);
        return null;
    }
}

async function getAIPreferences() {
    // The supplied Laravel route is POST, so use POST for reading as well.
    return await api(endpoint.aiPreferences, { action: 'get' });
}

async function saveAIPreferences(preferences) {
    try {
        const result = await api(endpoint.aiPreferences, {
            action: 'save',
            ...preferences
        });
        if (result.status === 'success') {
            toast(result.message || 'AI preferences saved.');
        } else {
            toast(result.message || 'Could not save AI preferences.');
        }
        return result;
    } catch (error) {
        toast(error.message);
        return null;
    }
}

async function loadAIPreferences() {
    openOverlay('AI engagement preferences', `
        <div class="space-y-5">
            <p class="text-sm text-muted">
                Choose how Opringo's AI engagement features may interact
                with your account.
            </p>
            <label class="flex items-center justify-between gap-4">
                <span>
                    <b>AI engagement</b>
                    <small class="block text-muted">Enable AI engagement features.</small>
                </span>
                <input id="aiEnabled" type="checkbox" class="accent-pink">
            </label>
            <label class="flex items-center justify-between gap-4">
                <span>
                    <b>AI reply suggestions</b>
                    <small class="block text-muted">Allow AI-assisted reply suggestions.</small>
                </span>
                <input id="aiReplies" type="checkbox" class="accent-pink">
            </label>
            <label class="flex items-center justify-between gap-4">
                <span>
                    <b>Personalized suggestions</b>
                    <small class="block text-muted">Allow personalized suggestions.</small>
                </span>
                <input id="aiSuggestions" type="checkbox" class="accent-pink">
            </label>
            <button type="button" class="primary-btn w-full" id="saveAIPrefs">
                Save preferences
            </button>
        </div>
    `);

    const saveButton = $('#saveAIPrefs');
    saveButton.disabled = true;
    saveButton.textContent = 'Loading preferences…';

    try {
        const result = await getAIPreferences();
        if (!result || result.status !== 'success') {
            throw new Error(result?.message || 'Could not load AI preferences.');
        }

        const p = result.preferences || result.data || {};
        $('#aiEnabled').checked = Boolean(p.enabled);
        $('#aiReplies').checked = Boolean(p.replies);
        $('#aiSuggestions').checked = Boolean(p.suggestions);
        saveButton.disabled = false;
        saveButton.textContent = 'Save preferences';

        saveButton.addEventListener('click', async () => {
            saveButton.disabled = true;
            saveButton.textContent = 'Saving…';

            const saved = await saveAIPreferences({
                enabled: $('#aiEnabled').checked,
                replies: $('#aiReplies').checked,
                suggestions: $('#aiSuggestions').checked
            });

            saveButton.disabled = false;
            saveButton.textContent = 'Save preferences';

            if (saved?.status === 'success') closeOverlay();
        });
    } catch (error) {
        saveButton.disabled = false;
        saveButton.textContent = 'Try again';
        saveButton.onclick = () => loadAIPreferences();
        toast(error.message);
    }
}

function showAuth(){ $('#authScreen').classList.remove('hidden');$('#appShell').classList.add('hidden') }
function showApp(){ $('#authScreen').classList.add('hidden');$('#appShell').classList.remove('hidden');const u=state.user||{};$('#helloName').textContent=u.name||u.username||'friend';$('#topAvatar').textContent=(u.name||u.username||'U')[0].toUpperCase();loadHome() }
function authTab(which){$$('.auth-tab').forEach(b=>b.classList.toggle('active',b.dataset.auth===which));$('#loginForm').classList.toggle('hidden',which!=='login');$('#registerForm').classList.toggle('hidden',which!=='register');$('#authMessage').textContent=''}
$$('.auth-tab').forEach(b=>b.addEventListener('click',()=>authTab(b.dataset.auth)));
$('#loginForm').addEventListener('submit',async e=>{e.preventDefault();const f=new FormData(e.currentTarget);$('#authMessage').textContent='Signing in…';try{const r=await api(endpoint.login,{email:f.get('email'),password:f.get('password')});if(r.status!=='success')throw new Error(r.message||'Login failed');state.user=r.user||{};
    state.userId=String(r.user?.id??r.user_id??'');

    if(!state.userId)throw new Error('Login succeeded but the response did not contain a user ID.');state.user={id:state.userId,name:state.user.name,username:state.user.username,avatar:state.user.avatar,bio:state.user.bio,points:state.user.points};
    localStorage.setItem('opringo_user_id',state.userId);
localStorage.setItem('opringo_user',JSON.stringify(state.user));

// Notify AI engagement that the user has logged in.
trackAIEvent('login', { source: 'login' })
    .then(res => console.log('AI LOGIN RESPONSE:', res));
    return;

$('#authMessage').textContent='';
showApp();
}catch(err){$('#authMessage').textContent=err.message}
    }
);
$('#registerForm').addEventListener('submit',async e=>{e.preventDefault();const f=new FormData(e.currentTarget);$('#authMessage').textContent='Creating account…';try{const r=await api(endpoint.register,Object.fromEntries(f.entries()));if(r.status!=='success')throw new Error(r.message||'Registration failed');$('#authMessage').textContent=r.message||'Account created. Sign in to continue.';authTab('login')}catch(err){$('#authMessage').textContent=err.message}});
function go(page) {
    state.page = page;

    $$('.page-view').forEach(p => {
        p.classList.toggle('hidden', p.id !== `page-${page}`);
    });

    $$('.bottom-nav button').forEach(b => {
        b.classList.toggle('active', b.dataset.page === page);
    });

    window.scrollTo(0, 0);

    // Trigger AI engagement when members page opens.
    if (page === 'discover') {
        trackAIEvent('members_page_view', {
            source: 'members_page'
        });
    }

    ({
        home: loadHome,
        discover: loadMembers,
        stories: loadStories,
        inbox: loadConversations,
        wallet: loadWallet,
        profile: loadProfile,
        gallery: loadGallery,
        groups: loadGroups,
        vip: loadVip,
        settings: loadSettings
    })[page]?.();
}
$$('[data-page]').forEach(b=>b.addEventListener('click',()=>go(b.dataset.page)));
function img(u){return u?esc(u):'https://placehold.co/500x400/392536/ffffff?text=Opringo'}
function memberCard(u){return `<article class="member-card"><img loading="lazy" src="${img(u.avatar||u.photo||u.image_url)}" onerror="this.src='https://placehold.co/500x400/392536/ffffff?text=User'"><div class="member-info"><h4>${esc(u.name||u.username||'Member')}</h4><p>@${esc(u.username||'member')} · ${esc(u.locality||u.state||u.country||'Opringo')}</p><button class="mini-btn" data-profile-id="${esc(u.id)}" data-profile-name="${esc(u.name||u.username||'Member')}">View profile</button></div></article>`}
async function loadHome(){try{const [m,c]=await Promise.all([api(endpoint.members,{}),api(endpoint.conversations,{})]);const members=m.members?.data||m.members||[];$('#homeMembers').innerHTML=members.slice(0,4).map(memberCard).join('')||'<div class="empty">No suggestions yet.</div>';renderConversations(c.conversations?.data||c.conversations||[],'#homeConversations')}catch(e){$('#homeMembers').innerHTML=`<div class="empty">${esc(e.message)}</div>`}}
async function loadMembers(search=''){const el=$('#discoverMembers');el.innerHTML='<div class="loading">Finding people…</div>';try{const r=await api(endpoint.members,{search});const arr=r.members?.data||r.members||[];el.innerHTML=arr.map(memberCard).join('')||'<div class="empty">No members found.</div>'}catch(e){el.innerHTML=`<div class="empty">${esc(e.message)}</div>`}}
$('#searchMembers').addEventListener('click',()=>loadMembers($('#memberSearch').value));$('#memberSearch').addEventListener('keydown',e=>{if(e.key==='Enter')loadMembers(e.target.value)});
document.addEventListener('click',e=>{const b=e.target.closest('[data-profile-id]');if(b)openMember(b.dataset.profileId,b.dataset.profileName)});
async function openMember(id,name){openOverlay(name,`<div class="loading">Loading profile…</div>`);try{const r=await api(endpoint.profile,{user_id:id,visitor_id:state.userId});if(r.status!=='success')throw new Error(r.message||'Unable to load profile');const p=r.profile||{};if(String(id)!==String(state.userId))trackAIEvent('profile_view',{target_user_id:id});$('#overlayContent').innerHTML=`<img class="w-full h-56 object-cover rounded-2xl" src="${img(p.avatar)}"><h3 class="text-2xl font-black mt-4">${esc(p.name||p.username)}</h3><p class="text-muted text-sm">@${esc(p.username||'')}</p><p class="mt-4 text-sm">${esc(p.bio||'No bio added yet.')}</p><button class="primary-btn w-full mt-5" id="friendBtn" data-friend="${esc(p.id)}"><i data-lucide="user-round-plus"></i> Add / remove friend</button><button class="outline-btn w-full mt-3" id="messageMember" data-chat-id="${esc(p.id)}" data-chat-name="${esc(p.name||p.username)}"><i data-lucide="message-circle"></i> Message</button>`;icons()}catch(e){$('#overlayContent').innerHTML=`<div class="empty">${esc(e.message)}</div>`}}
function openOverlay(title,html){$('#overlayTitle').textContent=title;$('#overlayContent').innerHTML=html;$('#pageOverlay').classList.remove('hidden');document.body.style.overflow='hidden';icons()}
function closeOverlay(){$('#pageOverlay').classList.add('hidden');document.body.style.overflow=''}$('#closeOverlay').addEventListener('click',closeOverlay);
document.addEventListener('click',async e=>{const f=e.target.closest('[data-friend]');if(f){try{const r=await api(endpoint.friend,{friend_id:f.dataset.friend});toast(r.status==='success'?'Friend list updated':r.message||'Done')}catch(x){toast(x.message)}}const m=e.target.closest('[data-chat-id]');if(m){state.activeChat={id:m.dataset.chatId,name:m.dataset.chatName};closeOverlay();go('inbox');openChat(state.activeChat)}});
function renderConversations(rows,target){$(target).innerHTML=rows.map(c=>{const other=String(c.user_id)===state.userId?c.chatee:c.user;const id=String(c.user_id)===state.userId?c.chatee_id:c.user_id;return `<button class="list-row text-left" data-chat-id="${esc(id)}" data-chat-name="${esc(other?.name||other?.username||'Conversation')}"><img src="${img(other?.avatar)}"><span class="grow"><h4>${esc(other?.name||other?.username||'Conversation')}</h4><p>${esc(c.message||c.last_message||'Open conversation')}</p></span><i data-lucide="chevron-right" class="text-pink"></i></button>`}).join('')||'<div class="empty">No conversations yet. Discover someone to start chatting.</div>';icons()}
async function loadConversations(){try{const r=await api(endpoint.conversations,{});const rows=r.conversations?.data||r.conversations||[];renderConversations(rows,'#conversationList');renderConversations(rows,'#homeConversations')}catch(e){$('#conversationList').innerHTML=`<div class="empty">${esc(e.message)}</div>`}}
async function openChat(chat){openOverlay(chat.name,`<div id="chatMessages" class="space-y-3"><div class="loading">Loading messages…</div></div><form id="sendChatForm" class="flex gap-2 mt-5"><input name="message" required class="flex-1 min-w-0 rounded-xl bg-panel2 p-3 outline-none" placeholder="Write a message…"><button class="primary-btn"><i data-lucide="send"></i></button></form>`);try{const r=await api(endpoint.messages,{receiver_id:chat.id});console.log('MESSAGES API RESPONSE:', r);const rows=r.messages?.data||r.messages||[];$('#chatMessages').innerHTML=rows.map(x=>`<div class="max-w-[85%] rounded-2xl p-3 ${String(x.sender_id)===state.userId?'ml-auto bg-pink/20':'bg-panel2'}"><p class="text-sm">${esc(x.message||x.body||'')}</p><p class="text-[10px] text-muted mt-1">${esc(x.created_at||'')}</p></div>`).join('')||'<div class="empty">Say hello and start the conversation.</div>'}catch(e){$('#chatMessages').innerHTML=`<div class="empty">${esc(e.message)}</div>`}$('#sendChatForm').addEventListener('submit',async e=>{e.preventDefault();const message=new FormData(e.currentTarget).get('message');try{const r=await api(endpoint.sendMessage,{receiver_id:chat.id,message});if(r.status!=='success')throw new Error(r.message||'Message not sent');trackAIEvent('message_sent',{receiver_id:chat.id});openChat(chat)}catch(x){toast(x.message)}})}
async function loadStories(){try{const r=await api(endpoint.stories,{});const rows=r.stories||[];$('#storyList').innerHTML=rows.map(s=>`<article class="story-card"><img src="${img(s.secure_url||s.url||s.image_url)}"><p>${esc(s.user?.username||s.username||'Community story')}</p></article>`).join('')||'<div class="empty">No stories available. Share the first moment.</div>'}catch(e){$('#storyList').innerHTML=`<div class="empty">${esc(e.message)}</div>`}}
$('#storyUpload').addEventListener('click',()=>toast('Story uploads require a media URL from your configured media uploader.'));$('#storyFile').addEventListener('change',()=>toast('Connect your Cloudinary/media upload flow to publish this file.'));
async function loadWallet(){try{const r=await api(endpoint.wallet,{});const rows=r.history?.data||r.history||r.transactions||[];$('#walletBalance').textContent=state.user?.points??'—';$('#walletHistory').innerHTML=rows.map(x=>`<div class="list-row"><span class="list-avatar grid place-items-center"><i data-lucide="arrow-left-right"></i></span><span class="grow"><h4>${esc(x.description||x.type||'Wallet activity')}</h4><p>${esc(x.created_at||'')}</p></span><b class="text-pink2">${esc(x.amount??x.points??'')}</b></div>`).join('')||'<div class="empty">No wallet activity found.</div>';icons()}catch(e){$('#walletHistory').innerHTML=`<div class="empty">${esc(e.message)}</div>`}}
$('#refreshWallet').addEventListener('click',loadWallet);
async function loadProfile(){try{const r=await api(endpoint.profile,{user_id:state.userId,visitor_id:state.userId});if(r.status!=='success')throw new Error(r.message||'Profile unavailable');state.user=r.profile||state.user;localStorage.setItem('opringo_user',JSON.stringify(state.user));const p=state.user||{};$('#profileCard').innerHTML=`<div class="profile-cover"></div><div class="flex items-end gap-3"><img class="profile-avatar" src="${img(p.avatar)}"><div class="pb-1"><h3 class="font-black text-lg">${esc(p.name||p.username||'My profile')}</h3><p class="text-xs text-muted">@${esc(p.username||'')}</p></div></div><p class="text-sm text-muted mt-4">${esc(p.bio||'Add a short bio to introduce yourself.')}</p><div class="grid grid-cols-3 gap-2 mt-5"><div class="profile-stat"><b>${esc(p.points??'0')}</b><span>Points</span></div><div class="profile-stat"><b>${esc(p.followers_count??'—')}</b><span>Followers</span></div><div class="profile-stat"><b>${esc(p.following_count??'—')}</b><span>Following</span></div></div>`;$('#helloName').textContent=p.name||p.username||'friend';$('#topAvatar').textContent=(p.name||p.username||'U')[0].toUpperCase()}catch(e){$('#profileCard').innerHTML=`<div class="empty">${esc(e.message)}</div>`}}
async function loadGallery(){try{const r=await api(endpoint.gallery,{});const rows=r.gallery?.data||r.gallery||r.photos||[];$('#galleryItems').innerHTML=rows.map(x=>`<div class="member-card"><img src="${img(x.url||x.image_url||x.secure_url)}"></div>`).join('')||'<div class="empty">Your gallery is empty.</div>'}catch(e){$('#galleryItems').innerHTML=`<div class="empty">${esc(e.message)}</div>`}}
async function loadGroups(){try{const r=await api(endpoint.groups,{});const rows=r.groups?.data||r.groups||[];$('#groupItems').innerHTML=rows.map(g=>`<div class="list-row"><span class="list-avatar grid place-items-center"><i data-lucide="users"></i></span><span class="grow"><h4>${esc(g.name||g.title||'Group')}</h4><p>${esc(g.description||'Community group')}</p></span><button class="mini-btn w-auto" data-join-group="${esc(g.id)}">View</button></div>`).join('')||'<div class="empty">No groups to show.</div>';icons()}catch(e){$('#groupItems').innerHTML=`<div class="empty">${esc(e.message)}</div>`}}

function loadSettings() {
    const settingsPage = $('#page-settings');
    if (!settingsPage) return;

    if (!$('#aiEngagementSettings')) {
        const button = document.createElement('button');
        button.className = 'setting-row';
        button.id = 'aiEngagementSettings';
        button.innerHTML = '<i data-lucide="sparkles"></i> AI engagement preferences <i data-lucide="chevron-right"></i>';
        const passwordButton = $('#changePassword');
        if (passwordButton) passwordButton.insertAdjacentElement('beforebegin', button);
        else settingsPage.appendChild(button);
        button.addEventListener('click', loadAIPreferences);
        icons();
    }
}

async function loadVip(){try{const r=await api(endpoint.vip,{});const rows=r.packages?.data||r.packages||r.plans||[];$('#vipItems').innerHTML=rows.map(v=>`<div class="list-row"><span class="list-avatar grid place-items-center"><i data-lucide="crown"></i></span><span class="grow"><h4>${esc(v.name||v.title||'VIP plan')}</h4><p>${esc(v.description||'Premium membership')}</p></span><b class="text-pink2">${esc(v.amount??v.price??'')}</b></div>`).join('')||'<div class="empty">No VIP plans available.</div>';icons()}catch(e){$('#vipItems').innerHTML=`<div class="empty">${esc(e.message)}</div>`}}
$$('[data-open]').forEach(b=>b.addEventListener('click',()=>{const type=b.dataset.open;if(type==='editProfilePage'){openOverlay('Edit profile',`<form id="editProfileForm" class="space-y-4"><label class="field-label">Display name<input name="name" value="${esc(state.user?.name||'')}"></label><label class="field-label">Bio<textarea name="bio" rows="4" class="w-full mt-2 rounded-xl bg-panel2 p-3">${esc(state.user?.bio||'')}</textarea></label><button class="primary-btn w-full">Save changes</button></form>`);$('#editProfileForm').addEventListener('submit',async e=>{e.preventDefault();const d=Object.fromEntries(new FormData(e.currentTarget));try{const r=await api(endpoint.saveProfile,d);if(r.status!=='success')throw new Error(r.message||'Could not save');toast(r.message||'Profile updated');closeOverlay();loadProfile()}catch(x){toast(x.message)}})}else if(type==='fundPage'){openOverlay('Add funds',`<form id="fundForm" class="space-y-4"><label class="field-label">Amount<input name="amount" type="number" min="1" required placeholder="Enter amount"></label><button class="primary-btn w-full">Continue to payment</button></form>`);$('#fundForm').addEventListener('submit',async e=>{e.preventDefault();try{const r=await api(endpoint.fund,{amount:new FormData(e.currentTarget).get('amount')});if(r.url)location.href=r.url;else toast(r.message||'Payment request submitted')}catch(x){toast(x.message)}})}else{openOverlay('Withdraw funds',`<form id="withdrawForm" class="space-y-4"><label class="field-label">Amount<input name="amount" type="number" min="1" required placeholder="Enter amount"></label><button class="primary-btn w-full">Request withdrawal</button></form>`);$('#withdrawForm').addEventListener('submit',async e=>{e.preventDefault();try{const r=await api(endpoint.withdraw,{amount:new FormData(e.currentTarget).get('amount')});toast(r.message||'Request submitted');if(r.status==='success')closeOverlay()}catch(x){toast(x.message)}})}}));
$('#logoutBtn').addEventListener('click',async()=>{try{await api(endpoint.logout,{},'GET')}catch{}localStorage.removeItem('opringo_user_id');localStorage.removeItem('opringo_user');state.userId=null;state.user=null;showAuth()});$('#changePassword').addEventListener('click',()=>openOverlay('Change password',`<form id="passwordForm" class="space-y-4"><label class="field-label">Current password<input name="old_password" type="password" required></label><label class="field-label">New password<input name="password" type="password" required></label><label class="field-label">Confirm new password<input name="password_confirmation" type="password" required></label><button class="primary-btn w-full">Update password</button></form>`));$('#deleteAccount').addEventListener('click',async()=>{if(!confirm('Are you sure you want to permanently delete your account?'))return;try{const r=await api(endpoint.deleteAccount,{});toast(r.message||'Request submitted')}catch(e){toast(e.message)}});
document.addEventListener('submit',async e=>{if(e.target.id==='passwordForm'){e.preventDefault();try{const r=await api(endpoint.changePassword,Object.fromEntries(new FormData(e.target)));toast(r.message||'Password updated')}catch(x){toast(x.message)}}});
function icons(){if(window.lucide)lucide.createIcons()}
if(state.userId){showApp()}else showAuth();icons();
