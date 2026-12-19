document.addEventListener("DOMContentLoaded", () => {
  const arabicLabels = {
    Discover: "اكتشف", Topics: "المواضيع", Communities: "المجتمعات", Unanswered: "بلا إجابة",
    "Search questions": "ابحث عن الأسئلة", "Search questions...": "ابحث عن الأسئلة...", "Ask a question": "اطرح سؤالاً",
    "Sign in": "تسجيل الدخول", "Join free": "انضم مجاناً", Notifications: "الإشعارات",
    "My profile": "ملفي الشخصي", "Saved questions": "الأسئلة المحفوظة", "Sign out": "تسجيل الخروج",
    "KNOWHUB MEMBER": "عضو في KnowHub", "Edit profile": "تعديل الملف الشخصي",
    "Sign in to follow": "سجّل الدخول للمتابعة", "＋ Sign in to follow": "＋ سجّل الدخول للمتابعة",
    Following: "تتابعه", "✓ Following": "✓ يتابع", Follow: "متابعة", "＋ Follow": "＋ متابعة",
    Ask: "اسأل", About: "نبذة", Questions: "الأسئلة", Answers: "الإجابات",
    Reputation: "النقاط", Followers: "المتابعون", "Recent answers": "أحدث الإجابات",
    "This student hasn’t added a bio yet.": "لم يضف هذا الطالب نبذة بعد.",
    "Find your people": "اعثر على مجتمعك", "FIND YOUR PEOPLE": "اعثر على مجتمعك",
    "Communities for every curiosity.": "مجتمعات لكل ما يثير فضولك.",
    "Start community.": "أنشئ مجتمعك.",
    "Join a place to learn together, share projects, and keep conversations focused on what you love.": "انضم إلى مساحة للتعلم معاً ومشاركة المشاريع والنقاش حول ما تحب.",
    DISCOVER: "اكتشف", "Explore communities": "استكشف المجتمعات", "Start community": "إنشاء مجتمع",
    "Start community ↗": "إنشاء مجتمع ↗", "Create community": "أنشئ مجتمعاً", "Create community ↗": "أنشئ مجتمعاً ↗",
    "Community name": "اسم المجتمع", "About this community": "نبذة عن المجتمع", "Related topic": "الموضوع المرتبط",
    "Post in a community": "انشر في مجتمع", "Post to the main feed": "انشر في الصفحة الرئيسية",
    "Post to community": "انشر في المجتمع", "＋ Join community": "＋ انضم إلى المجتمع", "Sign in to join": "سجّل الدخول للانضمام",
    "Add members": "إضافة أعضاء", "Username or email": "اسم المستخدم أو البريد الإلكتروني", "Send invitation": "إرسال دعوة",
    "＋ Send invitation": "＋ إرسال دعوة", "Accept invitation": "قبول الدعوة", Decline: "رفض", Accepted: "تم القبول", Declined: "تم الرفض",
    "invited you to join this community:": "دعاك للانضمام إلى هذا المجتمع:",
    "Only the community creator can invite members.": "يمكن لمنشئ المجتمع فقط دعوة الأعضاء.",
    "Enter a valid username or email address.": "أدخل اسم مستخدم أو بريدًا إلكترونيًا صالحًا.",
    "No KnowHub account was found for that username or email.": "لم يتم العثور على حساب KnowHub بهذا الاسم أو البريد الإلكتروني.",
    "You are already the creator of this community.": "أنت منشئ هذا المجتمع بالفعل.",
    "That person is already a member of this community.": "هذا الشخص عضو بالفعل في المجتمع.",
    "An invitation is already waiting for that person.": "هناك دعوة معلقة لهذا الشخص بالفعل.",
    "Invitation sent.": "تم إرسال الدعوة.", "This invitation is no longer pending.": "لم تعد هذه الدعوة معلقة.",
    "Choose whether to accept or decline the invitation.": "اختر قبول الدعوة أو رفضها.", "Invitation declined.": "تم رفض الدعوة.",
    "Open community": "افتح المجتمع", "Latest posts": "أحدث المنشورات", "All communities": "كل المجتمعات",
    "✓ Joined": "✓ منضم", "Joined community": "انضممت إلى المجتمع", "member": "عضو", "members": "أعضاء", "post": "منشور", "posts": "منشورات",
    "THE CONVERSATION": "النقاش", "Set the foundation": "ابدأ بتأسيس مجتمعك",
    "YOUR COMMUNITY, YOUR RULES": "مجتمعك، بطريقتك", "MAKE ROOM FOR GOOD IDEAS": "مساحة للأفكار الجيدة",
    "Give people with a shared interest a welcoming place to ask, learn, and build something together.": "امنح أصحاب الاهتمام المشترك مساحة مرحبة للسؤال والتعلم والعمل معاً.",
    "Choose a clear name and tell people what belongs here.": "اختر اسماً واضحاً واشرح ما الذي سيناقش هنا.",
    "Pick something people can recognize and search for.": "اختر اسماً يسهل تذكره والبحث عنه.",
    "What will members discuss, share, or learn together?": "ما الذي سيناقشه الأعضاء أو يتشاركونه أو يتعلمونه معاً؟",
    "Keep it welcoming and specific.": "اجعل الوصف واضحاً ومرحباً بالجميع.",
    "Choose a topic (optional)": "اختر موضوعاً (اختياري)",
    "You’ll become the first member and can invite others by sharing your community link.": "ستكون أول عضو ويمكنك دعوة الآخرين بمشاركة رابط المجتمع.",
    "Your next favorite community starts here.": "قد يبدأ مجتمعك المفضل التالي من هنا.",
    "Be the first to bring people together around an idea.": "كن أول من يجمع المهتمين حول فكرة واحدة.",
    "This community may have been removed. Explore other communities to find your people.": "ربما أزيل هذا المجتمع. استكشف مجتمعات أخرى للعثور على مجتمعك.",
    "Started by": "أنشأه", "Start the first conversation.": "ابدأ أول نقاش.",
    "Share a thoughtful question and help this community get going.": "شارك سؤالاً مفيداً وساعد المجتمع على الانطلاق.",
    "Join that community before posting there.": "انضم إلى المجتمع قبل النشر فيه.",
    "Your community is ready. Invite people to join the conversation.": "مجتمعك جاهز. ادعُ الآخرين للمشاركة في النقاش.",
    "You joined the community.": "انضممت إلى المجتمع.", "You left the community.": "غادرت المجتمع.",
    "No answers shared yet.": "لا توجد إجابات حتى الآن.", Joined: "انضم في", "Profile not found": "الملف الشخصي غير موجود",
    "We couldn’t find that student profile.": "لم نتمكن من العثور على هذا الملف الشخصي.",
    "Back to KnowHub": "العودة إلى KnowHub", "Explore topics": "استكشف المواضيع",
    "COMMUNITY FEED": "منشورات المجتمع", "Questions worth exploring": "أسئلة تستحق الاستكشاف",
    Latest: "الأحدث", Popular: "الأكثر شيوعاً", "Most answered": "الأكثر إجابة",
    "All topics": "كل المواضيع", Answers: "الإجابات", "Any status": "أي حالة",
    Filter: "تصفية", Clear: "مسح", Reputation: "النقاط", "Answer status": "حالة الإجابة",
    "Good questions build": "الأسئلة الجيدة تبني", "great understanding.": "فهماً أعمق.",
    "THE STUDENT KNOWLEDGE COMMUNITY": "مجتمع المعرفة الطلابي",
    "A space for curious CS and AI students to learn from each other, one thoughtful answer at a time.": "مساحة لطلاب الحاسوب والذكاء الاصطناعي ليتعلموا من بعضهم، إجابة مفيدة في كل مرة.",
    "Ask your first question": "اطرح أول سؤال", "Explore topics": "استكشف المواضيع", "Explore topics →": "استكشف المواضيع ←",
    "Ask your first question ↗": "اطرح أول سؤال ↗", "＋ Ask question": "＋ اطرح سؤالاً",
    "A BETTER WAY TO LEARN": "طريقة أفضل للتعلم", "Learn out loud.": "تعلّم بصوت عالٍ.",
    "Curiosity, shared.": "فضول نتشاركه.", "Better answers start here": "الإجابات الأفضل تبدأ هنا",
    "Find your topic": "اعثر على موضوعك", "Made for students.": "صُمم للطلاب.",
    "A welcoming space to ask, explain, and grow together.": "مساحة مرحبة للسؤال والشرح والنمو معاً.",
    "Good to see you.": "سعداء بعودتك.", "WELCOME BACK": "أهلاً بعودتك",
    "Sign in to pick up where you left off.": "سجّل الدخول لمتابعة ما بدأت.",
    "Email or username": "البريد الإلكتروني أو اسم المستخدم", Password: "كلمة المرور",
    "Create an account": "إنشاء حساب", "New to KnowHub?": "جديد في KnowHub؟",
    "Explore": "استكشف", Community: "المجتمع", "More information": "معلومات إضافية",
    "Good questions deserve great answers. Find your people, share what you know, and figure it out together.": "الأسئلة الجيدة تستحق إجابات مميزة. اعثر على مجتمعك وشارك معرفتك وتعلموا معاً.",
    "Drop into the feed and leave a little smarter than you arrived.": "تصفح المنشورات وغادر بمعرفة أكبر.",
    "Built for curious minds": "صُنع للعقول الفضولية", "Back to top ↑": "العودة للأعلى ↑",
    "Join KnowHub": "انضم إلى KnowHub", "Ask the community": "اسأل المجتمع",
    "Help center": "مركز المساعدة", "Contact us": "تواصل معنا", "Guidelines & help": "الإرشادات والمساعدة",
    "Curiosity looks good on you.": "الفضول يليق بك.", "Explore the feed": "استكشف المنشورات",
    "Start a conversation": "ابدأ نقاشاً", "Browse topics": "تصفح المواضيع",
    "No questions from": "لا توجد أسئلة من", "Share": "مشاركة", "↗ Share": "↗ مشاركة", "✓ Answered": "✓ تمت الإجابة", "ANSWERED": "تمت الإجابة",
    "YOUR READING LIST": "قائمة قراءتك", "Saved questions": "الأسئلة المحفوظة",
    "Keep thoughtful questions close and come back when you have time to explore.": "احتفظ بالأسئلة المهمة وعد إليها عندما يتاح لك وقت للاستكشاف.",
    "Your saved list is empty": "قائمتك المحفوظة فارغة", "Save questions that you want to read again.": "احفظ الأسئلة التي تريد قراءتها لاحقاً.",
    "FOLLOW YOUR CURIOSITY": "اتبع فضولك", "Find your people, discover a new idea, or ask the question you’ve been thinking about.": "اعثر على مجتمعك واكتشف فكرة جديدة أو اطرح السؤال الذي يشغلك.",
    "SHARE WHAT YOU’RE WONDERING": "شارك ما يدور في ذهنك", "A thoughtful question is the start of a great conversation.": "السؤال المدروس بداية نقاش رائع.",
    "Question title": "عنوان السؤال", Details: "التفاصيل", Topic: "الموضوع", Tags: "الوسوم", Optional: "اختياري", Cancel: "إلغاء", "Publish question": "انشر السؤال",
    "Profile photo": "الصورة الشخصية", "Full name": "الاسم الكامل", "About you": "نبذة عنك", "Save profile": "احفظ الملف الشخصي",
    "YOUR COMMUNITY": "مجتمعك", "Updates on the questions, answers, and students you care about.": "تحديثات عن الأسئلة والإجابات والطلاب الذين تتابعهم.",
    "Mark all as read": "تحديد الكل كمقروء", "You’re all caught up": "اطلعت على كل جديد",
    "When someone follows you, answers your question, or votes on your post, you’ll see it here.": "ستظهر هنا إشعارات المتابعة والإجابات والتصويت على منشوراتك.",
    "Algorithms and Data Structures": "الخوارزميات وهياكل البيانات", "Artificial Intelligence": "الذكاء الاصطناعي",
    "Computer Networks": "شبكات الحاسوب", Cybersecurity: "الأمن السيبراني", "Data Science": "علم البيانات",
    "Database Systems": "قواعد البيانات", "Machine Learning": "تعلم الآلة", "Web Development": "تطوير الويب",
    Python: "بايثون", Hidden: "مخفي", "Upvote": "تصويت إيجابي", Downvote: "تصويت سلبي",
    "Share": "مشاركة", "↗ Share": "↗ مشاركة", Answered: "تمت الإجابة", "✓ Answered": "✓ تمت الإجابة", "Page": "الصفحة", "Older": "الأقدم", "Newer": "الأحدث",
    "Ask what you’re curious about. Share what you’ve figured out. Your next “aha” might be one conversation away.": "اسأل عمّا يثير فضولك وشارك ما تعلمته. قد تبدأ فكرتك الجديدة من نقاش واحد.",
    "Unanswered questions": "أسئلة بلا إجابة", Contact: "تواصل", "Study Lounge": "مساحة الدراسة",
    "See all": "عرض الكل", "Find a post": "اعثر على منشور", "Go to sign in": "انتقل لتسجيل الدخول",
    "Contact us on GitHub": "تواصل معنا على GitHub", "KNOWHUB FIELD GUIDE": "دليل KnowHub",
    "Good question.": "سؤال رائع.", "Quick answers for getting the most out of your community.": "إجابات سريعة للاستفادة من مجتمعك.",
    "How do I ask a great question?": "كيف أطرح سؤالاً جيداً؟", "How do votes work?": "كيف يعمل التصويت؟",
    "Can I save a question?": "هل يمكنني حفظ سؤال؟", "STILL STUCK?": "ما زلت محتاراً؟",
    "Search KnowHub": "ابحث في KnowHub", "Every good community": "كل مجتمع رائع",
    "has a human side.": "له جانب إنساني.", "Need a hand? Pick the path that gets your message to the right people.": "تحتاج مساعدة؟ اختر الطريقة التي توصلك إلى الشخص المناسب.",
    "ACCOUNT & PROFILE": "الحساب والملف الشخصي", "QUESTIONS & FEEDBACK": "الأسئلة والملاحظات",
    "POSTS & COMMUNITY SAFETY": "المنشورات وسلامة المجتمع", "Questions in this topic": "أسئلة هذا الموضوع",
    "No questions here yet": "لا توجد أسئلة هنا بعد", "Ask the first question": "اطرح أول سؤال",
    "Your question": "سؤالك", "Edit question": "تعديل السؤال", "Save changes": "حفظ التغييرات",
    "Save question": "احفظ السؤال", "Helpful ideas live here": "تجد هنا أفكاراً مفيدة",
    "Accepted answer": "الإجابة المقبولة", "COMMUNITY ANSWER": "إجابة المجتمع",
    "Your Following feed is quiet": "منشورات من تتابعهم قليلة الآن",
    "The feed is ready for its first question": "المجتمع جاهز لأول سؤال",
    "Start a conversation and help your community learn.": "ابدأ نقاشاً وساعد مجتمعك على التعلم.",
    "Needs an answer": "تحتاج إجابة", "Has answers": "لها إجابات",
    "Tell us what you’re working on": "أخبرنا بما تعمل عليه", "Create my account": "أنشئ حسابي",
    "Already a member?": "لديك حساب بالفعل؟", "Your seat is waiting.": "مكانك بانتظارك.",
    "A COMMUNITY FOR CURIOUS MINDS": "مجتمع للعقول الفضولية", "Learn more": "تعلّم أكثر",
    "Who should we call you?": "بماذا نناديك؟", "Email address": "البريد الإلكتروني",
    "Confirm password": "تأكيد كلمة المرور", "Show": "إظهار", "Hide": "إخفاء",
    "Find an answer": "اعثر على إجابة", "or ask a better question.": "أو اطرح سؤالاً أفضل.",
    "Try another phrase or browse a topic to explore related questions.": "جرّب عبارة أخرى أو تصفح موضوعاً للعثور على أسئلة مشابهة.",
    "No matches yet": "لا توجد نتائج بعد", "Search": "بحث", "Results for": "نتائج البحث عن",
    "All clear": "كل شيء على ما يرام", "Moderation queue": "قائمة مراجعة المحتوى",
    "Mark all as read": "تحديد الكل كمقروء", "Back to the feed": "العودة للمنشورات",
    "Go to the feed": "اذهب إلى المنشورات", "Let’s find your way back": "لنعد بك إلى المكان الصحيح",
    "Your profile": "ملفك الشخصي", "Search in content": "ابحث في المحتوى",
    "Questions and answers": "الأسئلة والإجابات", "Follow your curiosity": "اتبع فضولك",
    "This student": "هذا الطالب", "Vote updated.": "تم تحديث التصويت.",
    "Vote could not be saved.": "تعذر حفظ التصويت.",
    "The server cannot create the profile photo folder. Give Apache write access to assets/uploads/avatars and try again.": "تعذر إنشاء مجلد الصور الشخصية على الخادم. امنح Apache صلاحية الكتابة في assets/uploads/avatars ثم حاول مرة أخرى.",
    "The server cannot save profile photos yet. Give Apache write access to assets/uploads/avatars and try again.": "لا يستطيع الخادم حفظ الصور الشخصية حالياً. امنح Apache صلاحية الكتابة في assets/uploads/avatars ثم حاول مرة أخرى.",
    "The server could not store that profile photo. Check Apache write access to assets/uploads/avatars and try again.": "تعذر حفظ الصورة على الخادم. تحقق من صلاحية Apache للكتابة في assets/uploads/avatars ثم حاول مرة أخرى.",
  };
  const englishLabels = Object.fromEntries(Object.entries(arabicLabels).map(([english, arabic]) => [arabic, english]));
  const languageButton = document.querySelector("[data-language-toggle]");
  const originalTextNodes = new WeakMap();
  const originalAttributes = new WeakMap();
  const englishTitle = document.title;
  const translate = (value, language) => {
    const dict = language === "ar" ? arabicLabels : englishLabels;
    const clean = value.trim();
    let translated = dict[clean];
    if (!translated && language === "ar") {
      const joined = clean.match(/^Joined (.+)$/);
      const count = clean.match(/^(\d+) (posts|answers)$/);
      const communityCount = clean.match(/^(\d+) communit(?:y|ies)$/);
      const communityStats = clean.match(/^(\d+) members? · (\d+) posts?$/);
      const page = clean.match(/^Page (\d+) of (\d+)$/);
      const found = clean.match(/^(\d+) found$/);
      const relativeTime = clean.match(/^(\d+)(m|h|d) ago$/);
      if (joined) translated = `تاريخ الانضمام: ${joined[1]}`;
      else if (count) translated = `${count[1]} ${count[2] === "posts" ? "منشور" : "إجابة"}`;
      else if (communityCount) translated = `${communityCount[1]} ${communityCount[1] === "1" ? "مجتمع" : "مجتمعات"}`;
      else if (communityStats) translated = `${communityStats[1]} ${communityStats[1] === "1" ? "عضو" : "أعضاء"} · ${communityStats[2]} ${communityStats[2] === "1" ? "منشور" : "منشورات"}`;
      else if (page) translated = `الصفحة ${page[1]} من ${page[2]}`;
      else if (found) translated = `${found[1]} نتيجة`;
      else if (clean === "just now") translated = "الآن";
      else if (relativeTime) {
        const amount = Number(relativeTime[1]);
        const unit = relativeTime[2];
        const forms = {
          m: amount === 1 ? "دقيقة واحدة" : amount === 2 ? "دقيقتان" : amount <= 10 ? `${amount} دقائق` : `${amount} دقيقة`,
          h: amount === 1 ? "ساعة واحدة" : amount === 2 ? "ساعتان" : amount <= 10 ? `${amount} ساعات` : `${amount} ساعة`,
          d: amount === 1 ? "يوم واحد" : amount === 2 ? "يومان" : amount <= 10 ? `${amount} أيام` : `${amount} يوم`,
        };
        translated = `منذ ${forms[unit]}`;
      }
    }
    return translated ? value.replace(clean, translated) : value;
  };
  const applyLanguage = (language) => {
    const isArabic = language === "ar";
    document.documentElement.lang = isArabic ? "ar" : "en";
    document.documentElement.dir = isArabic ? "rtl" : "ltr";
    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
    let textNode;
    while ((textNode = walker.nextNode())) {
      if (!textNode.parentElement.closest("script,style,[data-no-translate]")) {
        if (!originalTextNodes.has(textNode)) originalTextNodes.set(textNode, textNode.nodeValue);
        textNode.nodeValue = translate(originalTextNodes.get(textNode), language);
      }
    }
    document.querySelectorAll("[placeholder]").forEach((element) => {
      const original = originalAttributes.get(element) || {};
      if (!original.placeholder) original.placeholder = element.placeholder;
      originalAttributes.set(element, original);
      element.placeholder = translate(original.placeholder, language);
    });
    document.querySelectorAll("[aria-label]").forEach((element) => {
      const original = originalAttributes.get(element) || {};
      if (!original.ariaLabel) original.ariaLabel = element.getAttribute("aria-label");
      originalAttributes.set(element, original);
      element.setAttribute("aria-label", translate(original.ariaLabel, language));
    });
    document.title = translate(englishTitle, language);
    if (languageButton) {
      languageButton.textContent = isArabic ? "EN" : "عربي";
      languageButton.title = isArabic ? "English" : "العربية";
      languageButton.setAttribute("aria-label", isArabic ? "Switch to English" : "التبديل إلى العربية");
    }
  };
  let language = localStorage.getItem("knowhub-language") === "ar" ? "ar" : "en";
  applyLanguage(language);
  languageButton?.addEventListener("click", () => {
    language = language === "ar" ? "en" : "ar";
    localStorage.setItem("knowhub-language", language);
    applyLanguage(language);
  });

  document.querySelectorAll("img[data-avatar-fallback]").forEach((image) => {
    const showInitials = () => {
      if (!image.isConnected) return;
      const fallback = document.createElement("span");
      fallback.className = `${image.className} avatar-fallback`;
      fallback.setAttribute("aria-hidden", "true");
      fallback.textContent = image.dataset.avatarFallback || "?";
      image.replaceWith(fallback);
    };
    image.addEventListener("error", showInitials, { once: true });
    if (image.complete && image.naturalWidth === 0) showInitials();
  });

  const toggle = document.querySelector("[data-menu-toggle]");
  const nav = document.querySelector("[data-nav]");
  toggle?.addEventListener("click", () => {
    const open = toggle.getAttribute("aria-expanded") !== "true";
    toggle.setAttribute("aria-expanded", String(open));
    nav?.classList.toggle("nav-open", open);
  });
  nav?.querySelectorAll("a").forEach((link) => link.addEventListener("click", () => {
    toggle?.setAttribute("aria-expanded", "false");
    nav.classList.remove("nav-open");
  }));
  const userToggle = document.querySelector("[data-user-toggle]");
  userToggle?.addEventListener("click", () => {
    const open = userToggle.getAttribute("aria-expanded") !== "true";
    userToggle.setAttribute("aria-expanded", String(open));
    userToggle.closest(".user-menu")?.classList.toggle("open", open);
  });
  document.addEventListener("click", (event) => {
    if (!event.target.closest(".user-menu")) {
      userToggle?.setAttribute("aria-expanded", "false");
      userToggle?.closest(".user-menu")?.classList.remove("open");
    }
  });
  document
    .querySelectorAll("[data-dismiss]")
    .forEach((button) =>
      button.addEventListener("click", () =>
        button.closest(".alert")?.remove(),
      ),
    );
  document.querySelectorAll("[data-password]").forEach((button) =>
    button.addEventListener("click", () => {
      const field = document.getElementById(button.dataset.password);
      if (!field) return;
      field.type = field.type === "password" ? "text" : "password";
      button.textContent = field.type === "password" ? "Show" : "Hide";
      button.setAttribute(
        "aria-label",
        field.type === "password" ? "Show password" : "Hide password",
      );
    }),
  );
  document.querySelectorAll("[data-share-url]").forEach((button) =>
    button.addEventListener("click", async () => {
      const shareUrl = new URL(button.dataset.shareUrl, window.location.href).toString();
      try {
        if (navigator.share) {
          await navigator.share({
            title: button.dataset.shareTitle || document.title,
            url: shareUrl,
          });
        } else if (navigator.clipboard?.writeText) {
          await navigator.clipboard.writeText(shareUrl);
          const original = button.textContent;
          button.textContent = "✓ Copied";
          window.setTimeout(() => (button.textContent = original), 1800);
        } else {
          window.prompt("Copy this question link:", shareUrl);
        }
      } catch (error) {
        if (error.name !== "AbortError") {
          button.textContent = "Copy unavailable";
          window.setTimeout(() => (button.textContent = "↗ Share"), 1800);
        }
      }
    }),
  );
  document.querySelectorAll("[data-confirm]").forEach((form) =>
    form.addEventListener("submit", (event) => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    }),
  );
  document.querySelectorAll("[data-ajax-vote]").forEach((form) =>
    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      const submitter = event.submitter;
      if (!submitter || submitter.disabled) return;

      const controls = form.closest(".vote-rail, .vote-inline");
      const scope = form.closest(".question-card, .answer-card, .question-detail");
      if (!controls || !scope) return;

      const buttons = [...controls.querySelectorAll('button[name="value"]')];
      const score = scope.querySelector("[data-vote-score]");
      const previousVote = Number(controls.querySelector('button.voted[name="value"]')?.value || 0);
      const requestedVote = Number(submitter.value);
      const nextVote = previousVote === requestedVote ? 0 : requestedVote;
      const scoreBefore = Number.parseInt(score?.textContent || "", 10);
      const paintVote = (vote, value) => {
        buttons.forEach((button) => {
          button.classList.toggle("voted", Number(button.value) === vote);
        });
        if (score && Number.isFinite(value)) score.textContent = String(value);
      };

      paintVote(nextVote, Number.isFinite(scoreBefore) ? scoreBefore + nextVote - previousVote : scoreBefore);
      let status = controls.querySelector("[data-vote-feedback]");
      if (!status) {
        status = document.createElement("span");
        status.className = "sr-only";
        status.dataset.voteFeedback = "";
        status.setAttribute("aria-live", "polite");
        controls.append(status);
      }
      status.textContent = "Vote updated.";
      buttons.forEach((button) => { button.disabled = true; });
      controls.setAttribute("aria-busy", "true");

      try {
        const formData = new FormData(form);
        formData.set("_ajax", "1");
        formData.set(submitter.name, submitter.value);
        const response = await fetch(form.action || window.location.href, {
          method: "POST",
          body: formData,
          headers: { Accept: "application/json", "X-Requested-With": "XMLHttpRequest" },
          credentials: "same-origin",
        });
        if (!(response.headers.get("content-type") || "").toLowerCase().includes("application/json")) return;
        const result = await response.json();
        if (response.ok && result.ok) {
          paintVote(Number(result.my_vote), Number(result.score));
        } else {
          status.textContent = result.error || "Vote could not be saved.";
        }
      } catch (error) {
        // Keep the optimistic vote visible if this server cannot return JSON.
      } finally {
        buttons.forEach((button) => { button.disabled = false; });
        controls.removeAttribute("aria-busy");
      }
    }),
  );
  document.querySelectorAll("[data-count]").forEach((counter) => {
    const field = document.getElementById(counter.dataset.count);
    if (!field) return;
    const update = () => {
      counter.textContent = `${field.value.length} / ${field.maxLength}`;
    };
    field.addEventListener("input", update);
    update();
  });
  const backToTop = document.querySelector("[data-back-to-top]");
  backToTop?.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

  if ("IntersectionObserver" in window && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    const observer = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-visible");
        currentObserver.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -24px 0px" });
    document.querySelectorAll(".support-card,.contact-card,.category-card,.side-card,.answer-card,.moderation-card").forEach((card) => {
      card.classList.add("reveal-on-scroll");
      observer.observe(card);
    });
  }
});
