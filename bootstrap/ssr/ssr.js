import { defineComponent, unref, useSSRContext, mergeProps, withCtx, createVNode, openBlock, createBlock, toDisplayString, createCommentVNode, withModifiers, withDirectives, vModelText, createTextVNode, Fragment, renderList, ref, useModel, watch, nextTick, computed, onBeforeUnmount, mergeModels, inject, reactive, provide, onMounted, resolveDynamicComponent, renderSlot, createSSRApp, h } from "vue";
import { ssrRenderComponent, ssrInterpolate, ssrRenderAttr, ssrIncludeBooleanAttr, ssrRenderList, ssrRenderAttrs, ssrRenderSlot, ssrRenderClass, ssrRenderStyle, ssrLooseContain, ssrLooseEqual, ssrRenderVNode, ssrRenderDynamicModel, renderToString } from "vue/server-renderer";
import { usePage, useForm, Head, Link, router, createInertiaApp } from "@inertiajs/vue3";
import createServer from "@inertiajs/vue3/server";
const tz = "Asia/Kolkata";
const fmtDate = (d, opts = { day: "numeric", month: "long", year: "numeric" }) => d ? new Intl.DateTimeFormat("en-IN", { timeZone: tz, ...opts }).format(new Date(d.length === 10 ? d + "T00:00:00+05:30" : d)) : "";
const fmtDateTime = (d) => fmtDate(d, { day: "numeric", month: "short", year: "numeric", hour: "2-digit", minute: "2-digit" });
const dayParts = (d) => d ? { day: fmtDate(d, { day: "2-digit" }), month: fmtDate(d, { month: "short" }), weekday: fmtDate(d, { weekday: "short" }) } : null;
const fileSize = (n) => n > 1048576 ? (n / 1048576).toFixed(1) + " MB" : Math.max(1, Math.round(n / 1024)) + " KB";
const isExternal = (u) => /^https?:\/\//.test(u);
const _sfc_main$Z = /* @__PURE__ */ defineComponent({
  __name: "Account",
  __ssrInlineRender: true,
  props: {
    recoveryRemaining: {},
    passwordChanged: {},
    networks: {}
  },
  setup(__props) {
    usePage().props.admin.prefix;
    const form = useForm({ current_password: "", password: "", password_confirmation: "" });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "My account · HRI Admin" }, null, _parent));
      _push(`<h1 class="font-serif text-3xl">My account</h1><div class="mt-6 grid gap-8 lg:grid-cols-2"><form class="card space-y-4 p-5"><h2 class="font-serif text-xl">Change password</h2><p class="text-sm text-ink-muted">Last changed: ${ssrInterpolate(__props.passwordChanged ? unref(fmtDate)(__props.passwordChanged) : "never")}. At least 14 characters with upper- and lower-case letters, digits and symbols; passwords found in known breaches are refused.</p><div><label for="cp" class="field-label">Current password</label><input id="cp"${ssrRenderAttr("value", unref(form).current_password)} type="password" class="field" autocomplete="current-password">`);
      if (unref(form).errors.current_password) {
        _push(`<p class="field-error">${ssrInterpolate(unref(form).errors.current_password)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div><label for="np" class="field-label">New password</label><input id="np"${ssrRenderAttr("value", unref(form).password)} type="password" class="field" autocomplete="new-password">`);
      if (unref(form).errors.password) {
        _push(`<p class="field-error">${ssrInterpolate(unref(form).errors.password)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div><label for="np2" class="field-label">Confirm new password</label><input id="np2"${ssrRenderAttr("value", unref(form).password_confirmation)} type="password" class="field" autocomplete="new-password"></div><button class="btn btn-primary"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""}>Change password</button></form><section class="card space-y-3 p-5"><h2 class="font-serif text-xl">Two-factor authentication</h2><p class="text-sm">Status: <strong class="text-success">enabled</strong> (mandatory). Unused recovery codes: <strong>${ssrInterpolate(__props.recoveryRemaining)}</strong>.</p><button type="button" class="btn btn-ghost">Generate new recovery codes</button><p class="text-sm text-ink-muted">Lost your phone? Ask a security administrator to reset your 2FA; you will re-enrol at your next sign-in.</p><h2 class="pt-4 font-serif text-xl">Your approved networks</h2><ul class="text-sm"><!--[-->`);
      ssrRenderList(__props.networks, (n) => {
        _push(`<li><code>${ssrInterpolate(n.cidr)}</code> · ${ssrInterpolate(n.label)}</li>`);
      });
      _push(`<!--]-->`);
      if (!__props.networks.length) {
        _push(`<li class="text-ink-muted">Institution-wide networks apply.</li>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</ul></section></div><!--]-->`);
    };
  }
});
const _sfc_setup$Z = _sfc_main$Z.setup;
_sfc_main$Z.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Account.vue");
  return _sfc_setup$Z ? _sfc_setup$Z(props, ctx) : void 0;
};
const __vite_glob_0_0 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$Z
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$Y = /* @__PURE__ */ defineComponent({
  __name: "FareyMotif",
  __ssrInlineRender: true,
  props: {
    depth: { default: 7 },
    width: { default: 1200 },
    height: { default: 520 }
  },
  setup(__props) {
    const props = __props;
    const arcs = [];
    const walk = (a, b, level) => {
      if (level > props.depth) return;
      arcs.push({ x1: a[0] / a[1], x2: b[0] / b[1], level });
      const m = [a[0] + b[0], a[1] + b[1]];
      walk(a, m, level + 1);
      walk(m, b, level + 1);
    };
    for (let k = -1; k <= 1; k++) walk([k, 1], [k + 1, 1], 0);
    const sx = (x) => (x + 1) / 3 * props.width;
    const path = (a) => {
      const r = Math.abs(sx(a.x2) - sx(a.x1)) / 2;
      return `M${sx(a.x1).toFixed(1)},${props.height} A${r.toFixed(1)},${r.toFixed(1)} 0 0 1 ${sx(a.x2).toFixed(1)},${props.height}`;
    };
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<svg${ssrRenderAttrs(mergeProps({
        viewBox: `0 0 ${__props.width} ${__props.height}`,
        preserveAspectRatio: "xMidYMax slice",
        "aria-hidden": "true",
        focusable: "false",
        class: "pointer-events-none"
      }, _attrs))}><g fill="none" stroke="currentColor" stroke-linecap="round"><!--[-->`);
      ssrRenderList(arcs, (a, i) => {
        _push(`<path${ssrRenderAttr("d", path(a))}${ssrRenderAttr("stroke-width", (1.6 - a.level * 0.18).toFixed(2))}${ssrRenderAttr("opacity", (0.7 - a.level * 0.08).toFixed(2))}></path>`);
      });
      _push(`<!--]--></g><line x1="0"${ssrRenderAttr("y1", __props.height - 0.5)}${ssrRenderAttr("x2", __props.width)}${ssrRenderAttr("y2", __props.height - 0.5)} stroke="currentColor" stroke-width="1" opacity="0.6"></line></svg>`);
    };
  }
});
const _sfc_setup$Y = _sfc_main$Y.setup;
_sfc_main$Y.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/FareyMotif.vue");
  return _sfc_setup$Y ? _sfc_setup$Y(props, ctx) : void 0;
};
const _sfc_main$X = /* @__PURE__ */ defineComponent({
  __name: "AuthCard",
  __ssrInlineRender: true,
  props: {
    title: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), {
        title: `${__props.title} · HRI Admin`
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`<meta name="robots" content="noindex, nofollow"${_scopeId}>`);
          } else {
            return [
              createVNode("meta", {
                name: "robots",
                content: "noindex, nofollow"
              })
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`<main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-ink px-4 py-12">`);
      _push(ssrRenderComponent(_sfc_main$Y, {
        class: "absolute inset-x-0 bottom-0 h-full w-full text-gold-bright/30",
        depth: 6
      }, null, _parent));
      _push(`<div class="relative w-full max-w-md bg-white p-8 shadow-2xl"><p class="eyebrow">HRI Admin Portal</p><h1 class="mt-2 font-serif text-3xl">${ssrInterpolate(__props.title)}</h1>`);
      ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
      _push(`<p class="mt-8 border-t border-rule pt-4 text-xs text-ink-muted">Authorised users only. Access is restricted to approved networks; every sign-in and action is recorded.</p></div></main><!--]-->`);
    };
  }
});
const _sfc_setup$X = _sfc_main$X.setup;
_sfc_main$X.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Admin/AuthCard.vue");
  return _sfc_setup$X ? _sfc_setup$X(props, ctx) : void 0;
};
const _sfc_main$W = /* @__PURE__ */ defineComponent({
  __name: "Login",
  __ssrInlineRender: true,
  props: {
    status: {}
  },
  setup(__props) {
    const form = useForm({ email: "", password: "" });
    const submit = () => form.post(window.location.pathname, { onFinish: () => form.reset("password") });
    return (_ctx, _push, _parent, _attrs) => {
      _push(ssrRenderComponent(_sfc_main$X, mergeProps({ title: "Sign in" }, _attrs), {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            if (__props.status) {
              _push2(`<p class="mt-4 border-l-4 border-gold bg-paper-deep px-3 py-2 text-sm" role="status"${_scopeId}>${ssrInterpolate(__props.status)}</p>`);
            } else {
              _push2(`<!---->`);
            }
            _push2(`<form class="mt-6 space-y-4" novalidate${_scopeId}><div${_scopeId}><label for="email" class="field-label"${_scopeId}>Official e-mail</label><input id="email"${ssrRenderAttr("value", unref(form).email)} type="email" class="field" autocomplete="username" required${ssrRenderAttr("aria-invalid", !!unref(form).errors.email)} aria-describedby="email-err"${_scopeId}>`);
            if (unref(form).errors.email) {
              _push2(`<p id="email-err" class="field-error" role="alert"${_scopeId}>${ssrInterpolate(unref(form).errors.email)}</p>`);
            } else {
              _push2(`<!---->`);
            }
            _push2(`</div><div${_scopeId}><label for="password" class="field-label"${_scopeId}>Password</label><input id="password"${ssrRenderAttr("value", unref(form).password)} type="password" class="field" autocomplete="current-password" required${_scopeId}></div><button type="submit" class="btn btn-primary w-full justify-center"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""}${_scopeId}>Continue</button></form>`);
          } else {
            return [
              __props.status ? (openBlock(), createBlock("p", {
                key: 0,
                class: "mt-4 border-l-4 border-gold bg-paper-deep px-3 py-2 text-sm",
                role: "status"
              }, toDisplayString(__props.status), 1)) : createCommentVNode("", true),
              createVNode("form", {
                class: "mt-6 space-y-4",
                novalidate: "",
                onSubmit: withModifiers(submit, ["prevent"])
              }, [
                createVNode("div", null, [
                  createVNode("label", {
                    for: "email",
                    class: "field-label"
                  }, "Official e-mail"),
                  withDirectives(createVNode("input", {
                    id: "email",
                    "onUpdate:modelValue": ($event) => unref(form).email = $event,
                    type: "email",
                    class: "field",
                    autocomplete: "username",
                    required: "",
                    "aria-invalid": !!unref(form).errors.email,
                    "aria-describedby": "email-err"
                  }, null, 8, ["onUpdate:modelValue", "aria-invalid"]), [
                    [vModelText, unref(form).email]
                  ]),
                  unref(form).errors.email ? (openBlock(), createBlock("p", {
                    key: 0,
                    id: "email-err",
                    class: "field-error",
                    role: "alert"
                  }, toDisplayString(unref(form).errors.email), 1)) : createCommentVNode("", true)
                ]),
                createVNode("div", null, [
                  createVNode("label", {
                    for: "password",
                    class: "field-label"
                  }, "Password"),
                  withDirectives(createVNode("input", {
                    id: "password",
                    "onUpdate:modelValue": ($event) => unref(form).password = $event,
                    type: "password",
                    class: "field",
                    autocomplete: "current-password",
                    required: ""
                  }, null, 8, ["onUpdate:modelValue"]), [
                    [vModelText, unref(form).password]
                  ])
                ]),
                createVNode("button", {
                  type: "submit",
                  class: "btn btn-primary w-full justify-center",
                  disabled: unref(form).processing
                }, "Continue", 8, ["disabled"])
              ], 32)
            ];
          }
        }),
        _: 1
      }, _parent));
    };
  }
});
const _sfc_setup$W = _sfc_main$W.setup;
_sfc_main$W.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Auth/Login.vue");
  return _sfc_setup$W ? _sfc_setup$W(props, ctx) : void 0;
};
const __vite_glob_0_1 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$W
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$V = /* @__PURE__ */ defineComponent({
  __name: "RecoveryCodes",
  __ssrInlineRender: true,
  props: {
    codes: {}
  },
  setup(__props) {
    const prefix = "/" + (usePage().url.split("/")[1] ?? "");
    return (_ctx, _push, _parent, _attrs) => {
      _push(ssrRenderComponent(_sfc_main$X, mergeProps({ title: "Recovery codes" }, _attrs), {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            if (__props.codes.length) {
              _push2(`<!--[--><p class="mt-3 text-sm text-ink-soft"${_scopeId}>Store these single-use codes somewhere safe and offline (e.g. a sealed envelope with the IT officer). Each code works once if you lose your device. <strong${_scopeId}>They will not be shown again.</strong></p><ul class="mt-4 grid grid-cols-2 gap-2 bg-paper-deep p-4 font-mono text-sm"${_scopeId}><!--[-->`);
              ssrRenderList(__props.codes, (c) => {
                _push2(`<li${_scopeId}>${ssrInterpolate(c)}</li>`);
              });
              _push2(`<!--]--></ul><!--]-->`);
            } else {
              _push2(`<p class="mt-3 text-sm text-ink-soft"${_scopeId}>Recovery codes are only displayed once, right after they are generated. You can generate a new set from “My account”.</p>`);
            }
            _push2(ssrRenderComponent(unref(Link), {
              href: prefix,
              class: "btn btn-primary mt-6 w-full justify-center"
            }, {
              default: withCtx((_2, _push3, _parent3, _scopeId2) => {
                if (_push3) {
                  _push3(`Continue to the dashboard`);
                } else {
                  return [
                    createTextVNode("Continue to the dashboard")
                  ];
                }
              }),
              _: 1
            }, _parent2, _scopeId));
          } else {
            return [
              __props.codes.length ? (openBlock(), createBlock(Fragment, { key: 0 }, [
                createVNode("p", { class: "mt-3 text-sm text-ink-soft" }, [
                  createTextVNode("Store these single-use codes somewhere safe and offline (e.g. a sealed envelope with the IT officer). Each code works once if you lose your device. "),
                  createVNode("strong", null, "They will not be shown again.")
                ]),
                createVNode("ul", { class: "mt-4 grid grid-cols-2 gap-2 bg-paper-deep p-4 font-mono text-sm" }, [
                  (openBlock(true), createBlock(Fragment, null, renderList(__props.codes, (c) => {
                    return openBlock(), createBlock("li", { key: c }, toDisplayString(c), 1);
                  }), 128))
                ])
              ], 64)) : (openBlock(), createBlock("p", {
                key: 1,
                class: "mt-3 text-sm text-ink-soft"
              }, "Recovery codes are only displayed once, right after they are generated. You can generate a new set from “My account”.")),
              createVNode(unref(Link), {
                href: prefix,
                class: "btn btn-primary mt-6 w-full justify-center"
              }, {
                default: withCtx(() => [
                  createTextVNode("Continue to the dashboard")
                ]),
                _: 1
              })
            ];
          }
        }),
        _: 1
      }, _parent));
    };
  }
});
const _sfc_setup$V = _sfc_main$V.setup;
_sfc_main$V.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Auth/RecoveryCodes.vue");
  return _sfc_setup$V ? _sfc_setup$V(props, ctx) : void 0;
};
const __vite_glob_0_2 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$V
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$U = /* @__PURE__ */ defineComponent({
  __name: "TwoFactorChallenge",
  __ssrInlineRender: true,
  props: {
    reauth: { type: Boolean }
  },
  setup(__props) {
    const recovery = ref(false);
    const form = useForm({ code: "", recovery_code: "" });
    const submit = () => form.post(window.location.pathname, { onFinish: () => form.reset() });
    return (_ctx, _push, _parent, _attrs) => {
      _push(ssrRenderComponent(_sfc_main$X, mergeProps({
        title: __props.reauth ? "Confirm it’s you" : "Two-factor authentication"
      }, _attrs), {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`<p class="mt-3 text-sm text-ink-soft"${_scopeId}>${ssrInterpolate(recovery.value ? "Enter one of your single-use recovery codes." : "Enter the 6-digit code from your authenticator app.")}</p><form class="mt-6 space-y-4"${_scopeId}>`);
            if (!recovery.value) {
              _push2(`<div${_scopeId}><label for="code" class="field-label"${_scopeId}>Authentication code</label><input id="code"${ssrRenderAttr("value", unref(form).code)} inputmode="numeric" pattern="[0-9 ]*" autocomplete="one-time-code" maxlength="7" class="field text-center font-mono text-2xl tracking-[0.4em]" autofocus required${_scopeId}></div>`);
            } else {
              _push2(`<div${_scopeId}><label for="rc" class="field-label"${_scopeId}>Recovery code</label><input id="rc"${ssrRenderAttr("value", unref(form).recovery_code)} autocomplete="off" class="field font-mono" required${_scopeId}></div>`);
            }
            if (unref(form).errors.code) {
              _push2(`<p class="field-error" role="alert"${_scopeId}>${ssrInterpolate(unref(form).errors.code)}</p>`);
            } else {
              _push2(`<!---->`);
            }
            _push2(`<button type="submit" class="btn btn-primary w-full justify-center"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""}${_scopeId}>Verify</button></form>`);
            if (!__props.reauth) {
              _push2(`<button type="button" class="mt-4 text-sm text-ink-soft underline"${_scopeId}>${ssrInterpolate(recovery.value ? "Use authenticator code" : "Lost your device? Use a recovery code")}</button>`);
            } else {
              _push2(`<!---->`);
            }
          } else {
            return [
              createVNode("p", { class: "mt-3 text-sm text-ink-soft" }, toDisplayString(recovery.value ? "Enter one of your single-use recovery codes." : "Enter the 6-digit code from your authenticator app."), 1),
              createVNode("form", {
                class: "mt-6 space-y-4",
                onSubmit: withModifiers(submit, ["prevent"])
              }, [
                !recovery.value ? (openBlock(), createBlock("div", { key: 0 }, [
                  createVNode("label", {
                    for: "code",
                    class: "field-label"
                  }, "Authentication code"),
                  withDirectives(createVNode("input", {
                    id: "code",
                    "onUpdate:modelValue": ($event) => unref(form).code = $event,
                    inputmode: "numeric",
                    pattern: "[0-9 ]*",
                    autocomplete: "one-time-code",
                    maxlength: "7",
                    class: "field text-center font-mono text-2xl tracking-[0.4em]",
                    autofocus: "",
                    required: ""
                  }, null, 8, ["onUpdate:modelValue"]), [
                    [vModelText, unref(form).code]
                  ])
                ])) : (openBlock(), createBlock("div", { key: 1 }, [
                  createVNode("label", {
                    for: "rc",
                    class: "field-label"
                  }, "Recovery code"),
                  withDirectives(createVNode("input", {
                    id: "rc",
                    "onUpdate:modelValue": ($event) => unref(form).recovery_code = $event,
                    autocomplete: "off",
                    class: "field font-mono",
                    required: ""
                  }, null, 8, ["onUpdate:modelValue"]), [
                    [vModelText, unref(form).recovery_code]
                  ])
                ])),
                unref(form).errors.code ? (openBlock(), createBlock("p", {
                  key: 2,
                  class: "field-error",
                  role: "alert"
                }, toDisplayString(unref(form).errors.code), 1)) : createCommentVNode("", true),
                createVNode("button", {
                  type: "submit",
                  class: "btn btn-primary w-full justify-center",
                  disabled: unref(form).processing
                }, "Verify", 8, ["disabled"])
              ], 32),
              !__props.reauth ? (openBlock(), createBlock("button", {
                key: 0,
                type: "button",
                class: "mt-4 text-sm text-ink-soft underline",
                onClick: ($event) => recovery.value = !recovery.value
              }, toDisplayString(recovery.value ? "Use authenticator code" : "Lost your device? Use a recovery code"), 9, ["onClick"])) : createCommentVNode("", true)
            ];
          }
        }),
        _: 1
      }, _parent));
    };
  }
});
const _sfc_setup$U = _sfc_main$U.setup;
_sfc_main$U.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Auth/TwoFactorChallenge.vue");
  return _sfc_setup$U ? _sfc_setup$U(props, ctx) : void 0;
};
const __vite_glob_0_3 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$U
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$T = /* @__PURE__ */ defineComponent({
  __name: "TwoFactorSetup",
  __ssrInlineRender: true,
  props: {
    qr: {},
    secret: {}
  },
  setup(__props) {
    const form = useForm({ code: "" });
    const submit = () => form.post(window.location.pathname);
    return (_ctx, _push, _parent, _attrs) => {
      _push(ssrRenderComponent(_sfc_main$X, mergeProps({ title: "Set up two-factor authentication" }, _attrs), {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`<p class="mt-3 text-sm text-ink-soft"${_scopeId}>Two-factor authentication is mandatory for every administrator. Scan this code with an authenticator app (e.g. Google Authenticator, Microsoft Authenticator, FreeOTP, Aegis).</p><div class="mx-auto mt-5 w-56 border border-rule p-2" role="img" aria-label="QR code for authenticator enrolment"${_scopeId}>${__props.qr ?? ""}</div><details class="mt-3 text-sm"${_scopeId}><summary class="cursor-pointer text-ink-soft underline"${_scopeId}>Can’t scan? Enter this key manually</summary><p class="mt-2 break-all font-mono text-ink"${_scopeId}>${ssrInterpolate(__props.secret)}</p></details><form class="mt-6 space-y-3"${_scopeId}><label for="code" class="field-label"${_scopeId}>Enter the 6-digit code shown in the app</label><input id="code"${ssrRenderAttr("value", unref(form).code)} inputmode="numeric" autocomplete="one-time-code" maxlength="7" class="field text-center font-mono text-2xl tracking-[0.4em]" required${_scopeId}>`);
            if (unref(form).errors.code) {
              _push2(`<p class="field-error" role="alert"${_scopeId}>${ssrInterpolate(unref(form).errors.code)}</p>`);
            } else {
              _push2(`<!---->`);
            }
            _push2(`<button type="submit" class="btn btn-primary w-full justify-center"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""}${_scopeId}>Activate</button></form>`);
          } else {
            return [
              createVNode("p", { class: "mt-3 text-sm text-ink-soft" }, "Two-factor authentication is mandatory for every administrator. Scan this code with an authenticator app (e.g. Google Authenticator, Microsoft Authenticator, FreeOTP, Aegis)."),
              createVNode("div", {
                class: "mx-auto mt-5 w-56 border border-rule p-2",
                role: "img",
                "aria-label": "QR code for authenticator enrolment",
                innerHTML: __props.qr
              }, null, 8, ["innerHTML"]),
              createVNode("details", { class: "mt-3 text-sm" }, [
                createVNode("summary", { class: "cursor-pointer text-ink-soft underline" }, "Can’t scan? Enter this key manually"),
                createVNode("p", { class: "mt-2 break-all font-mono text-ink" }, toDisplayString(__props.secret), 1)
              ]),
              createVNode("form", {
                class: "mt-6 space-y-3",
                onSubmit: withModifiers(submit, ["prevent"])
              }, [
                createVNode("label", {
                  for: "code",
                  class: "field-label"
                }, "Enter the 6-digit code shown in the app"),
                withDirectives(createVNode("input", {
                  id: "code",
                  "onUpdate:modelValue": ($event) => unref(form).code = $event,
                  inputmode: "numeric",
                  autocomplete: "one-time-code",
                  maxlength: "7",
                  class: "field text-center font-mono text-2xl tracking-[0.4em]",
                  required: ""
                }, null, 8, ["onUpdate:modelValue"]), [
                  [vModelText, unref(form).code]
                ]),
                unref(form).errors.code ? (openBlock(), createBlock("p", {
                  key: 0,
                  class: "field-error",
                  role: "alert"
                }, toDisplayString(unref(form).errors.code), 1)) : createCommentVNode("", true),
                createVNode("button", {
                  type: "submit",
                  class: "btn btn-primary w-full justify-center",
                  disabled: unref(form).processing
                }, "Activate", 8, ["disabled"])
              ], 32)
            ];
          }
        }),
        _: 1
      }, _parent));
    };
  }
});
const _sfc_setup$T = _sfc_main$T.setup;
_sfc_main$T.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Auth/TwoFactorSetup.vue");
  return _sfc_setup$T ? _sfc_setup$T(props, ctx) : void 0;
};
const __vite_glob_0_4 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$T
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$S = /* @__PURE__ */ defineComponent({
  __name: "Branding",
  __ssrInlineRender: true,
  props: {
    current: {},
    history: {}
  },
  setup(__props) {
    const props = __props;
    usePage().props.admin.prefix;
    const upload = useForm({ file: null, alt: props.current?.alt ?? "Harish-Chandra Research Institute emblem" });
    const alt = useForm({ alt: props.current?.alt ?? "" });
    const when2 = (s) => new Date(s).toLocaleString("en-IN", { dateStyle: "medium", timeStyle: "short" });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Official emblem · HRI Admin" }, null, _parent));
      _push(`<h1 class="font-serif text-3xl">Official emblem</h1><p class="mt-2 max-w-2xl text-sm text-ink-muted"> The emblem appears in the header and footer of every page, in search-engine structured data and in social-media previews. Changes go live immediately and are recorded in the audit log. </p><section class="card mt-6 grid gap-6 p-5 md:grid-cols-2" aria-labelledby="cur"><div><h2 id="cur" class="font-serif text-xl">Current emblem</h2>`);
      if (__props.current) {
        _push(`<div class="mt-3 flex flex-wrap items-center gap-6"><div class="border border-rule bg-white p-3"><img${ssrRenderAttr("src", __props.current.url)}${ssrRenderAttr("alt", __props.current.alt)} class="h-24 w-auto"></div><div class="rounded-sm bg-ink p-3"><img${ssrRenderAttr("src", __props.current.url)} alt="" class="h-11 w-auto rounded-sm bg-white/95 p-0.5"></div></div>`);
      } else {
        _push(`<p class="mt-3 text-sm">No emblem uploaded — the placeholder monogram is shown.</p>`);
      }
      if (__props.current) {
        _push(`<p class="mt-2 text-xs text-ink-muted">${ssrInterpolate(__props.current.width)}×${ssrInterpolate(__props.current.height)} px · ${ssrInterpolate(when2(__props.current.uploaded_at))}`);
        if (__props.current.uploaded_by) {
          _push(`<!--[--> · ${ssrInterpolate(__props.current.uploaded_by)}<!--]-->`);
        } else {
          _push(`<!---->`);
        }
        _push(`</p>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.current) {
        _push(`<form class="mt-4 flex items-end gap-2"><div class="grow"><label for="alt2" class="field-label">Alternative text</label><input id="alt2"${ssrRenderAttr("value", unref(alt).alt)} class="field" required minlength="3" maxlength="150"></div><button class="btn btn-ghost"${ssrIncludeBooleanAttr(unref(alt).processing) ? " disabled" : ""}>Save</button></form>`);
      } else {
        _push(`<!---->`);
      }
      if (unref(alt).errors.alt) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(alt).errors.alt)}</p>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.current) {
        _push(`<button type="button" class="mt-4 text-sm text-alert underline">Remove emblem</button>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><form aria-labelledby="up"><h2 id="up" class="font-serif text-xl">Upload a new emblem</h2><label for="ef" class="field-label mt-3">Image file (PNG, JPEG or WebP; max 2 MB)</label><input id="ef" type="file" accept=".png,.jpg,.jpeg,.webp" class="field" required aria-describedby="efh"><p id="efh" class="mt-1 text-xs text-ink-muted">Use a transparent PNG at least 256 px tall. SVG is not accepted for security reasons. The image is scanned and re-encoded on the server.</p>`);
      if (unref(upload).errors.file) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(upload).errors.file)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<label for="alt1" class="field-label mt-3">Alternative text</label><input id="alt1"${ssrRenderAttr("value", unref(upload).alt)} class="field" required minlength="3" maxlength="150">`);
      if (unref(upload).errors.alt) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(upload).errors.alt)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<button class="btn btn-primary mt-4"${ssrIncludeBooleanAttr(unref(upload).processing || !unref(upload).file) ? " disabled" : ""}>Upload and publish</button><p class="mt-2 text-xs text-ink-muted">You will be asked to confirm your authenticator code if you have not done so recently.</p></form></section>`);
      if (__props.history.length > 1) {
        _push(`<section class="mt-8" aria-labelledby="hist"><h2 id="hist" class="font-serif text-xl">Previous emblems</h2><ul class="mt-3 grid gap-4 sm:grid-cols-3 lg:grid-cols-5"><!--[-->`);
        ssrRenderList(__props.history, (h2) => {
          _push(`<li class="card flex flex-col items-center gap-2 p-3 text-center text-xs"><img${ssrRenderAttr("src", h2.url)}${ssrRenderAttr("alt", h2.alt)} class="h-16 w-auto" loading="lazy"><span class="text-ink-muted">${ssrInterpolate(when2(h2.uploaded_at))}</span>`);
          if (__props.current?.path === h2.path) {
            _push(`<span class="font-medium text-success">Active</span>`);
          } else {
            _push(`<button type="button" class="link">Restore</button>`);
          }
          _push(`</li>`);
        });
        _push(`<!--]--></ul></section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<!--]-->`);
    };
  }
});
const _sfc_setup$S = _sfc_main$S.setup;
_sfc_main$S.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Branding.vue");
  return _sfc_setup$S ? _sfc_setup$S(props, ctx) : void 0;
};
const __vite_glob_0_5 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$S
}, Symbol.toStringTag, { value: "Module" }));
const tone = {
  compliant: "bg-[#e3f0e5] text-success",
  certified: "bg-[#e3f0e5] text-success",
  assessed: "bg-[#e3f0e5] text-success",
  in_progress: "bg-[#fff4d6] text-[#6b4e00]",
  assessment_in_progress: "bg-[#fff4d6] text-[#6b4e00]",
  partial: "bg-[#fff4d6] text-[#6b4e00]",
  not_verified: "bg-paper text-ink-muted",
  none: "bg-paper text-ink-muted",
  not_assessed: "bg-paper text-ink-muted",
  implemented: "bg-[#e3f0e5] text-success",
  not_applicable: "bg-paper text-ink-muted",
  gap: "bg-[#fbe4e1] text-alert",
  withdrawn: "bg-[#fbe4e1] text-alert",
  expired: "bg-[#fbe4e1] text-alert",
  pass: "bg-[#e3f0e5] text-success",
  warn: "bg-[#fff4d6] text-[#6b4e00]",
  fail: "bg-[#fbe4e1] text-alert",
  error: "bg-[#fbe4e1] text-alert",
  skip: "bg-paper text-ink-muted"
};
const tag = "inline-block rounded-sm px-1.5 py-0.5 text-xs font-medium";
const date = (s) => s ? new Date(s).toLocaleDateString("en-IN", { day: "numeric", month: "short", year: "numeric" }) : "—";
const when = (s) => s ? new Date(s.replace(" ", "T")).toLocaleString("en-IN", { dateStyle: "medium", timeStyle: "short" }) : "—";
const _sfc_main$R = /* @__PURE__ */ defineComponent({
  __name: "Checks",
  __ssrInlineRender: true,
  props: {
    labels: {},
    results: {},
    runs: {}
  },
  setup(__props) {
    const p = usePage().props.admin.prefix;
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Automated compliance checks · HRI Admin" }, null, _parent));
      _push(`<p class="text-sm">`);
      _push(ssrRenderComponent(unref(Link), {
        href: `${unref(p)}/compliance`,
        class: "link"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`← Compliance &amp; certifications`);
          } else {
            return [
              createTextVNode("← Compliance & certifications")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</p><div class="mt-2 flex flex-wrap items-end justify-between gap-3"><h1 class="font-serif text-3xl">Automated compliance checks</h1><button type="button" class="btn btn-primary">Run checks now</button></div><p class="mt-2 max-w-3xl rounded-sm border-l-4 border-gold bg-paper p-3 text-sm"> These checks run every night at 02:30 IST against the live website. They detect common, machine-testable problems only. They are <strong>monitoring indicators, not a formal or independent assessment</strong>, and they never change a standard&#39;s compliance or certification status. WCAG conformance in particular needs manual testing with keyboard and screen readers. </p>`);
      if (__props.results.length) {
        _push(`<p class="mt-4 text-sm text-ink-muted">Latest run: ${ssrInterpolate(unref(when)(__props.results[0].created_at))} against ${ssrInterpolate(__props.results[0].target)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<ul class="mt-4 space-y-3"><!--[-->`);
      ssrRenderList(__props.results, (r) => {
        _push(`<li class="card p-4"><div class="flex flex-wrap items-start gap-3"><span class="${ssrRenderClass([[unref(tag), unref(tone)[r.status]], "w-12 text-center uppercase"])}">${ssrInterpolate(r.status)}</span><div class="min-w-0 grow"><h2 class="font-medium">${ssrInterpolate(__props.labels[r.check] ?? r.check)}</h2><p class="text-sm">${ssrInterpolate(r.summary)}</p>`);
        if (r.details && Object.values(r.details).some((v) => Array.isArray(v) ? v.length : v)) {
          _push(`<details class="mt-2 text-xs"><summary class="cursor-pointer">Details</summary><pre class="mt-2 max-h-80 overflow-auto whitespace-pre-wrap bg-paper p-2">${ssrInterpolate(JSON.stringify(r.details, null, 2))}</pre></details>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div></div></li>`);
      });
      _push(`<!--]-->`);
      if (!__props.results.length) {
        _push(`<li class="text-ink-muted">No checks have run yet. Select “Run checks now” or wait for the nightly run.</li>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</ul>`);
      if (__props.runs.length > 1) {
        _push(`<section class="mt-8" aria-labelledby="hist"><h2 id="hist" class="font-serif text-xl">Recent runs</h2><ul class="mt-2 text-sm"><!--[-->`);
        ssrRenderList(__props.runs, (r) => {
          _push(`<li>${ssrInterpolate(unref(when)(r.at))} — ${ssrInterpolate(r.fail)} failed, ${ssrInterpolate(r.warn)} warnings</li>`);
        });
        _push(`<!--]--></ul></section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<!--]-->`);
    };
  }
});
const _sfc_setup$R = _sfc_main$R.setup;
_sfc_main$R.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Compliance/Checks.vue");
  return _sfc_setup$R ? _sfc_setup$R(props, ctx) : void 0;
};
const __vite_glob_0_6 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$R
}, Symbol.toStringTag, { value: "Module" }));
function xsrf() {
  const m = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
  return m ? decodeURIComponent(m[1]) : "";
}
class ApiError extends Error {
  constructor(message, errors = {}, status = 0) {
    super(message);
    this.errors = errors;
    this.status = status;
  }
  errors;
  status;
}
async function api(url, init = {}) {
  const isForm = init.body instanceof FormData;
  const res = await fetch(url, {
    method: init.method ?? "GET",
    credentials: "same-origin",
    headers: {
      Accept: "application/json",
      "X-Requested-With": "XMLHttpRequest",
      "X-XSRF-TOKEN": xsrf(),
      ...init.body && !isForm ? { "Content-Type": "application/json" } : {}
    },
    body: init.body ? isForm ? init.body : JSON.stringify(init.body) : void 0
  });
  if (res.status === 204) return void 0;
  const data = await res.json().catch(() => ({}));
  if (!res.ok) {
    const errs = data?.errors ?? {};
    const first = Object.values(errs)[0]?.[0];
    throw new ApiError(first ?? data?.message ?? (res.status === 419 ? "Your session expired. Reload the page." : `Request failed (${res.status}).`), errs, res.status);
  }
  return data;
}
const _sfc_main$Q = /* @__PURE__ */ defineComponent({
  __name: "MediaPicker",
  __ssrInlineRender: true,
  props: /* @__PURE__ */ mergeModels({
    multiple: { type: Boolean, default: false },
    category: { default: null },
    startTab: { default: "library" },
    title: { default: "Choose an image" }
  }, {
    "open": { type: Boolean, ...{ default: false } },
    "openModifiers": {}
  }),
  emits: /* @__PURE__ */ mergeModels(["select"], ["update:open"]),
  setup(__props, { emit: __emit }) {
    const props = __props;
    const open = useModel(__props, "open");
    const base = `${usePage().props.admin.prefix}/media`;
    const dlg = ref();
    const tab = ref(props.startTab);
    const q = ref("");
    const cat = ref("");
    const items = ref([]);
    const next = ref(1);
    const loading = ref(false);
    const error = ref("");
    const chosen = ref(/* @__PURE__ */ new Map());
    const categories = ref([]);
    const status = ref("");
    const pending = ref([]);
    const uploadCat = ref("");
    const uploading = ref(false);
    let timer;
    async function load(reset = false) {
      if (reset) {
        items.value = [];
        next.value = 1;
      }
      if (!next.value || loading.value) return;
      loading.value = true;
      error.value = "";
      try {
        const params = new URLSearchParams({ page: String(next.value), pickable: "1", q: q.value, ...cat.value ? { category: cat.value } : {}, ...categories.value.length ? {} : { with_categories: "1" } });
        const r = await api(`${base}?${params}`);
        if (r.categories) {
          categories.value = r.categories;
          const def = r.categories.find((c) => c.slug === props.category);
          if (def && !uploadCat.value) uploadCat.value = String(def.id);
          if (def && !cat.value && reset) {
            cat.value = String(def.id);
            loading.value = false;
            return;
          }
        }
        items.value.push(...r.data);
        next.value = r.next;
        status.value = `${r.total} image${r.total === 1 ? "" : "s"} found`;
      } catch (e) {
        error.value = e.message;
      } finally {
        loading.value = false;
      }
    }
    watch([q, cat], () => {
      clearTimeout(timer);
      timer = window.setTimeout(() => load(true), 300);
    });
    watch(open, async (v) => {
      if (v) {
        tab.value = props.startTab;
        chosen.value = /* @__PURE__ */ new Map();
        error.value = "";
        await nextTick();
        dlg.value?.showModal();
        if (!items.value.length) load(true);
      } else if (dlg.value?.open) dlg.value.close();
    });
    const canUpload = computed(() => pending.value.length > 0 && pending.value.every((p) => p.decorative || p.alt.trim().length >= 3));
    onBeforeUnmount(() => pending.value.forEach((p) => URL.revokeObjectURL(p.url)));
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<dialog${ssrRenderAttrs(mergeProps({
        ref_key: "dlg",
        ref: dlg,
        class: "m-auto w-[min(72rem,96vw)] max-h-[92vh] border border-rule bg-white p-0 text-ink shadow-2xl backdrop:bg-ink/60",
        "aria-labelledby": "mp-title"
      }, _attrs))}><div class="flex items-center justify-between border-b border-rule bg-paper-deep px-5 py-3"><h2 id="mp-title" class="font-serif text-xl">${ssrInterpolate(__props.title)}</h2><button type="button" class="btn btn-ghost px-3 py-1">Close<span class="sr-only"> image picker</span></button></div><div class="flex gap-1 border-b border-rule px-5 pt-3" role="tablist"><button type="button" role="tab"${ssrRenderAttr("aria-selected", tab.value === "library")} class="${ssrRenderClass([tab.value === "library" ? "border-b-2 border-ink" : "text-ink-muted", "px-4 py-2 text-sm font-medium"])}">Media Library</button><button type="button" role="tab"${ssrRenderAttr("aria-selected", tab.value === "upload")} class="${ssrRenderClass([tab.value === "upload" ? "border-b-2 border-ink" : "text-ink-muted", "px-4 py-2 text-sm font-medium"])}">Upload new</button></div><p class="sr-only" aria-live="polite">${ssrInterpolate(status.value)}</p>`);
      if (error.value) {
        _push(`<p class="mx-5 mt-3 border-l-4 border-alert bg-[#fbeeec] p-3 text-sm" role="alert">${ssrInterpolate(error.value)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="p-5" style="${ssrRenderStyle(tab.value === "library" ? null : { display: "none" })}"><div class="flex flex-wrap gap-3"><div class="grow"><label for="mp-q" class="sr-only">Search images</label><input id="mp-q"${ssrRenderAttr("value", q.value)} type="search" class="field" placeholder="Search by title, alt text, file name, tag or where it is used…"></div><div><label for="mp-c" class="sr-only">Category</label><select id="mp-c" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(cat.value) ? ssrLooseContain(cat.value, "") : ssrLooseEqual(cat.value, "")) ? " selected" : ""}>All categories</option><!--[-->`);
      ssrRenderList(categories.value, (c) => {
        _push(`<option${ssrRenderAttr("value", String(c.id))}${ssrIncludeBooleanAttr(Array.isArray(cat.value) ? ssrLooseContain(cat.value, String(c.id)) : ssrLooseEqual(cat.value, String(c.id))) ? " selected" : ""}>${ssrInterpolate(c.name)}</option>`);
      });
      _push(`<!--]--></select></div></div><ul class="mt-4 grid max-h-[55vh] grid-cols-2 gap-3 overflow-y-auto sm:grid-cols-4 lg:grid-cols-6" aria-label="Library images"><!--[-->`);
      ssrRenderList(items.value, (m) => {
        _push(`<li><button type="button" class="${ssrRenderClass([chosen.value.has(m.id) ? "border-ink" : "border-transparent hover:border-rule", "group relative block w-full border-2 text-left focus-visible:outline-offset-2"])}"${ssrRenderAttr("aria-pressed", chosen.value.has(m.id))}${ssrRenderAttr("title", m.title ?? "")}><img${ssrRenderAttr("src", m.thumb ?? "")} alt="" loading="lazy" class="aspect-square w-full bg-paper-deep object-cover"><span class="block truncate px-1 py-1 text-xs">${ssrInterpolate(m.title || "Untitled")}</span><span class="sr-only">${ssrInterpolate(m.alt ? `Alternative text: ${m.alt}` : "No alternative text")}</span>`);
        if (m.needs_alt) {
          _push(`<span class="absolute left-1 top-1 bg-alert px-1 text-[10px] font-semibold text-white">No alt text</span>`);
        } else {
          _push(`<!---->`);
        }
        if (chosen.value.has(m.id)) {
          _push(`<span class="absolute right-1 top-1 bg-ink px-1.5 text-xs text-white" aria-hidden="true">✓</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</button></li>`);
      });
      _push(`<!--]--></ul>`);
      if (!loading.value && !items.value.length) {
        _push(`<p class="mt-6 text-sm text-ink-muted">No images found. Use “Upload new” to add one.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="mt-4 flex items-center gap-3">`);
      if (next.value) {
        _push(`<button type="button" class="btn btn-ghost"${ssrIncludeBooleanAttr(loading.value) ? " disabled" : ""}>${ssrInterpolate(loading.value ? "Loading…" : "Load more")}</button>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.multiple) {
        _push(`<!--[--><span class="ml-auto text-sm">${ssrInterpolate(chosen.value.size)} selected</span><button type="button" class="btn btn-primary"${ssrIncludeBooleanAttr(!chosen.value.size) ? " disabled" : ""}>Use selected</button><!--]-->`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div></div><div class="p-5" style="${ssrRenderStyle(tab.value === "upload" ? null : { display: "none" })}"><label class="flex cursor-pointer flex-col items-center justify-center border-2 border-dashed border-rule bg-paper p-6 text-center hover:border-ink"><span class="font-medium">Drop images here or <span class="link">choose files</span></span><span class="mt-1 text-xs text-ink-muted">JPEG, PNG, WebP or GIF · up to 15 MB each${ssrInterpolate(__props.multiple ? " · several at once" : "")}</span><input type="file" class="sr-only" accept=".jpg,.jpeg,.png,.webp,.gif"${ssrIncludeBooleanAttr(__props.multiple) ? " multiple" : ""}></label>`);
      if (pending.value.length) {
        _push(`<div class="mt-4 max-h-[48vh] space-y-3 overflow-y-auto"><!--[-->`);
        ssrRenderList(pending.value, (p, i) => {
          _push(`<div class="grid gap-3 border border-rule p-3 md:grid-cols-[7rem_1fr]"><img${ssrRenderAttr("src", p.url)} alt="" class="h-28 w-28 bg-paper-deep object-contain"><div class="grid gap-2 md:grid-cols-2"><p class="text-xs text-ink-muted md:col-span-2">${ssrInterpolate(p.file.name)} · ${ssrInterpolate(unref(fileSize)(p.file.size))}</p><div class="md:col-span-2"><label${ssrRenderAttr("for", `mp-alt-${i}`)} class="field-label">Alternative text`);
          if (!p.decorative) {
            _push(`<span class="text-alert" aria-hidden="true"> *</span>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</label><input${ssrRenderAttr("id", `mp-alt-${i}`)}${ssrRenderAttr("value", p.alt)} class="field"${ssrIncludeBooleanAttr(p.decorative) ? " disabled" : ""}${ssrIncludeBooleanAttr(!p.decorative) ? " required" : ""} maxlength="500" placeholder="Describe what the image shows, e.g. “Prof. A. Sen lecturing in the main auditorium”"></div><label class="flex items-center gap-2 text-sm md:col-span-2"><input${ssrIncludeBooleanAttr(Array.isArray(p.decorative) ? ssrLooseContain(p.decorative, null) : p.decorative) ? " checked" : ""} type="checkbox" class="accent-ink"> Decorative only (conveys no information; screen readers skip it)</label><div><label${ssrRenderAttr("for", `mp-t-${i}`)} class="field-label">Title</label><input${ssrRenderAttr("id", `mp-t-${i}`)}${ssrRenderAttr("value", p.title)} class="field" maxlength="255"></div><div><label${ssrRenderAttr("for", `mp-cr-${i}`)} class="field-label">Credit / copyright</label><input${ssrRenderAttr("id", `mp-cr-${i}`)}${ssrRenderAttr("value", p.credit)} class="field" maxlength="500" placeholder="e.g. Photo: HRI / A. Kumar"></div><div class="md:col-span-2"><label${ssrRenderAttr("for", `mp-ca-${i}`)} class="field-label">Caption</label><input${ssrRenderAttr("id", `mp-ca-${i}`)}${ssrRenderAttr("value", p.caption)} class="field" maxlength="1000"></div>`);
          if (p.err) {
            _push(`<p class="field-error md:col-span-2" role="alert">${ssrInterpolate(p.err)}</p>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<button type="button" class="justify-self-start text-xs text-alert underline">Remove</button></div></div>`);
        });
        _push(`<!--]--></div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="mt-4 flex flex-wrap items-end gap-3"><div><label for="mp-uc" class="field-label">Category</label><select id="mp-uc" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(uploadCat.value) ? ssrLooseContain(uploadCat.value, "") : ssrLooseEqual(uploadCat.value, "")) ? " selected" : ""}>—</option><!--[-->`);
      ssrRenderList(categories.value, (c) => {
        _push(`<option${ssrRenderAttr("value", String(c.id))}${ssrIncludeBooleanAttr(Array.isArray(uploadCat.value) ? ssrLooseContain(uploadCat.value, String(c.id)) : ssrLooseEqual(uploadCat.value, String(c.id))) ? " selected" : ""}>${ssrInterpolate(c.name)}</option>`);
      });
      _push(`<!--]--></select></div><button type="button" class="btn btn-primary ml-auto"${ssrIncludeBooleanAttr(!canUpload.value || uploading.value) ? " disabled" : ""}>${ssrInterpolate(uploading.value ? "Uploading…" : `Upload ${pending.value.length || ""} and use`)}</button></div>`);
      if (pending.value.length && !canUpload.value) {
        _push(`<p class="mt-2 text-xs text-ink-muted">Each image needs alternative text (at least 3 characters) or must be marked decorative.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div></dialog>`);
    };
  }
});
const _sfc_setup$Q = _sfc_main$Q.setup;
_sfc_main$Q.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Admin/MediaPicker.vue");
  return _sfc_setup$Q ? _sfc_setup$Q(props, ctx) : void 0;
};
const _sfc_main$P = /* @__PURE__ */ defineComponent({
  __name: "MediaDetailsDialog",
  __ssrInlineRender: true,
  props: /* @__PURE__ */ mergeModels({
    item: {}
  }, {
    "open": { type: Boolean, ...{ default: false } },
    "openModifiers": {}
  }),
  emits: /* @__PURE__ */ mergeModels(["updated"], ["update:open"]),
  setup(__props, { emit: __emit }) {
    const props = __props;
    const open = useModel(__props, "open");
    const prefix = usePage().props.admin.prefix;
    const dlg = ref();
    const form = ref({ title: "", alt: "", is_decorative: false, caption: "", credit: "", source: "", focal_x: 50, focal_y: 50 });
    const error = ref("");
    const saving = ref(false);
    watch(open, async (v) => {
      if (v) {
        const i = props.item;
        form.value = { title: i.title ?? "", alt: i.alt ?? "", is_decorative: i.is_decorative, caption: i.caption ?? "", credit: i.credit ?? "", source: i.source ?? "", focal_x: i.focal_x, focal_y: i.focal_y };
        error.value = "";
        await nextTick();
        dlg.value?.showModal();
      } else dlg.value?.close();
    });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<dialog${ssrRenderAttrs(mergeProps({
        ref_key: "dlg",
        ref: dlg,
        class: "m-auto w-[min(44rem,96vw)] border border-rule bg-white p-0 backdrop:bg-ink/60",
        "aria-labelledby": "md-t"
      }, _attrs))}><form class="grid gap-3 p-5"><h2 id="md-t" class="font-serif text-xl">Image details</h2><p class="text-xs text-ink-muted">Changes apply wherever this image is used (${ssrInterpolate(__props.item.usages ?? "n/a")} place(s)).</p><div><p class="field-label">Focal point <span class="font-normal text-ink-muted">(click the image; keeps the subject visible when cropped to fit)</span></p><div class="relative inline-block cursor-crosshair"><img${ssrRenderAttr("src", __props.item.preview ?? __props.item.thumb ?? "")} alt="" class="max-h-56 w-auto"><span class="pointer-events-none absolute h-5 w-5 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-gold/80 shadow" style="${ssrRenderStyle({ left: `${form.value.focal_x}%`, top: `${form.value.focal_y}%` })}" aria-hidden="true"></span></div><div class="mt-1 flex gap-3 text-sm"><label>X % <input${ssrRenderAttr("value", form.value.focal_x)} type="number" min="0" max="100" class="field w-20"></label><label>Y % <input${ssrRenderAttr("value", form.value.focal_y)} type="number" min="0" max="100" class="field w-20"></label></div></div><div><label for="md-alt" class="field-label">Alternative text`);
      if (!form.value.is_decorative) {
        _push(`<span class="text-alert" aria-hidden="true"> *</span>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</label><input id="md-alt"${ssrRenderAttr("value", form.value.alt)} class="field" maxlength="500"${ssrIncludeBooleanAttr(form.value.is_decorative) ? " disabled" : ""}></div><label class="flex items-center gap-2 text-sm"><input${ssrIncludeBooleanAttr(Array.isArray(form.value.is_decorative) ? ssrLooseContain(form.value.is_decorative, null) : form.value.is_decorative) ? " checked" : ""} type="checkbox" class="accent-ink"> Decorative only</label><div class="grid gap-3 md:grid-cols-2"><div><label for="md-ti" class="field-label">Title</label><input id="md-ti"${ssrRenderAttr("value", form.value.title)} class="field" maxlength="255"></div><div><label for="md-cr" class="field-label">Credit / copyright</label><input id="md-cr"${ssrRenderAttr("value", form.value.credit)} class="field" maxlength="500"></div><div class="md:col-span-2"><label for="md-ca" class="field-label">Caption</label><input id="md-ca"${ssrRenderAttr("value", form.value.caption)} class="field" maxlength="1000"></div><div class="md:col-span-2"><label for="md-so" class="field-label">Photographer / source</label><input id="md-so"${ssrRenderAttr("value", form.value.source)} class="field" maxlength="500"></div></div>`);
      if (error.value) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(error.value)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="flex flex-wrap items-center gap-2"><button class="btn btn-primary"${ssrIncludeBooleanAttr(saving.value) ? " disabled" : ""}>Save</button><button type="button" class="btn btn-ghost">Cancel</button><a${ssrRenderAttr("href", `${unref(prefix)}/media/${__props.item.id}`)} target="_blank" class="link ml-auto text-sm">Crop, replace or view usage in the Media Library ↗</a></div></form></dialog>`);
    };
  }
});
const _sfc_setup$P = _sfc_main$P.setup;
_sfc_main$P.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Admin/MediaDetailsDialog.vue");
  return _sfc_setup$P ? _sfc_setup$P(props, ctx) : void 0;
};
const KEY = /* @__PURE__ */ Symbol("mediaMap");
function provideMediaMap(initial = {}) {
  const map = reactive({ ...initial });
  provide(KEY, map);
  return map;
}
function useMediaMap(prefix) {
  const map = inject(KEY, reactive({}));
  const pending = /* @__PURE__ */ new Set();
  async function ensure(ids) {
    const missing = ids.filter((i) => i && !map[i] && !pending.has(i));
    if (!missing.length) return;
    missing.forEach((i) => pending.add(i));
    const r = await api(`${prefix}/media/lookup?ids=${missing.join(",")}`).catch(() => ({}));
    Object.assign(map, r);
  }
  const put = (items) => items.forEach((m) => map[m.id] = m);
  return { map, ensure, put };
}
const _sfc_main$O = /* @__PURE__ */ defineComponent({
  __name: "MediaField",
  __ssrInlineRender: true,
  props: /* @__PURE__ */ mergeModels({
    id: {},
    label: {},
    required: { type: Boolean },
    category: {},
    help: {},
    error: {}
  }, {
    "modelValue": {},
    "modelModifiers": {}
  }),
  emits: ["update:modelValue"],
  setup(__props) {
    const model = useModel(__props, "modelValue");
    const prefix = usePage().props.admin.prefix;
    const { map, ensure, put } = useMediaMap(prefix);
    const picker = ref(false);
    const startTab = ref("library");
    const details = ref(false);
    ref();
    const item = computed(() => typeof model.value === "number" || typeof model.value === "string" && /^\d+$/.test(model.value) ? map[Number(model.value)] ?? null : null);
    const legacy = computed(() => typeof model.value === "string" && !/^\d+$/.test(model.value) ? model.value : null);
    onMounted(() => item.value === null && model.value && !legacy.value && ensure([Number(model.value)]));
    watch(model, (v) => v && !legacy.value && ensure([Number(v)]));
    const pick = (items) => {
      if (items[0]) {
        put(items);
        model.value = items[0].id;
      }
    };
    const updated = (m) => put([m]);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<div${ssrRenderAttrs(mergeProps({
        id: __props.id,
        role: "group",
        "aria-labelledby": `${__props.id}-l`,
        "aria-describedby": [__props.help && `${__props.id}-h`, __props.error && `${__props.id}-e`].filter(Boolean).join(" ") || void 0
      }, _attrs))}><p${ssrRenderAttr("id", `${__props.id}-l`)} class="field-label">${ssrInterpolate(__props.label)}`);
      if (__props.required) {
        _push(`<span class="text-alert" aria-hidden="true"> *</span>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</p><div class="flex flex-wrap items-start gap-4 border border-rule bg-paper p-3"><div class="h-28 w-28 shrink-0 bg-paper-deep">`);
      if (item.value?.thumb) {
        _push(`<img${ssrRenderAttr("src", item.value.thumb)}${ssrRenderAttr("alt", item.value.alt ?? "")} class="h-28 w-28 object-cover">`);
      } else if (legacy.value) {
        _push(`<img${ssrRenderAttr("src", legacy.value)} alt="" class="h-28 w-28 object-cover">`);
      } else {
        _push(`<span class="flex h-full items-center justify-center text-xs text-ink-muted">No image</span>`);
      }
      _push(`</div><div class="min-w-0 grow text-sm">`);
      if (item.value) {
        _push(`<!--[--><p class="font-medium">${ssrInterpolate(item.value.title || "Untitled image")}</p><p class="text-ink-muted">${ssrInterpolate(item.value.width)}×${ssrInterpolate(item.value.height)} px`);
        if (item.value.category) {
          _push(`<span> · ${ssrInterpolate(item.value.category)}</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</p><p class="mt-1"><span class="text-ink-muted">Alt text:</span> ${ssrInterpolate(item.value.is_decorative ? "(decorative)" : item.value.alt || "—")}</p>`);
        if (item.value.needs_alt) {
          _push(`<p class="mt-1 font-medium text-alert">Add alternative text before saving.</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`<!--]-->`);
      } else if (legacy.value) {
        _push(`<p class="text-ink-muted">Legacy image <code class="break-all">${ssrInterpolate(legacy.value)}</code> — choose a library image to replace it.</p>`);
      } else if (model.value) {
        _push(`<p class="text-ink-muted">Loading…</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="mt-2 flex flex-wrap gap-2"><button type="button" class="btn btn-ghost px-2 py-1 text-xs">Upload new image</button><button type="button" class="btn btn-ghost px-2 py-1 text-xs">${ssrInterpolate(model.value ? "Replace…" : "Select from Media Library")}</button>`);
      if (item.value) {
        _push(`<!--[--><button type="button" class="btn btn-ghost px-2 py-1 text-xs">Preview</button><button type="button" class="btn btn-ghost px-2 py-1 text-xs">Edit image details</button><!--]-->`);
      } else {
        _push(`<!---->`);
      }
      if (model.value) {
        _push(`<button type="button" class="px-2 py-1 text-xs text-alert underline">Remove</button>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div></div></div>`);
      if (__props.help) {
        _push(`<p${ssrRenderAttr("id", `${__props.id}-h`)} class="mt-1 text-xs text-ink-muted">${ssrInterpolate(__props.help)}</p>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.error) {
        _push(`<p${ssrRenderAttr("id", `${__props.id}-e`)} class="field-error" role="alert">${ssrInterpolate(__props.error)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(ssrRenderComponent(_sfc_main$Q, {
        open: picker.value,
        "onUpdate:open": ($event) => picker.value = $event,
        category: __props.category,
        "start-tab": startTab.value,
        title: __props.label,
        onSelect: pick
      }, null, _parent));
      if (item.value) {
        _push(ssrRenderComponent(_sfc_main$P, {
          open: details.value,
          "onUpdate:open": ($event) => details.value = $event,
          item: item.value,
          onUpdated: updated
        }, null, _parent));
      } else {
        _push(`<!---->`);
      }
      _push(`<dialog class="m-auto max-w-[94vw] border border-rule bg-white p-3 backdrop:bg-ink/70"${ssrRenderAttr("aria-label", `Preview: ${item.value?.title ?? "image"}`)}>`);
      if (item.value?.preview) {
        _push(`<img${ssrRenderAttr("src", item.value.preview)}${ssrRenderAttr("alt", item.value.alt ?? "")} class="max-h-[80vh] w-auto">`);
      } else {
        _push(`<!---->`);
      }
      _push(`<form method="dialog" class="mt-2 text-right"><button class="btn btn-ghost px-3 py-1">Close preview</button></form></dialog></div>`);
    };
  }
});
const _sfc_setup$O = _sfc_main$O.setup;
_sfc_main$O.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Admin/MediaField.vue");
  return _sfc_setup$O ? _sfc_setup$O(props, ctx) : void 0;
};
const _sfc_main$N = /* @__PURE__ */ defineComponent({
  __name: "EvidenceUpload",
  __ssrInlineRender: true,
  props: {
    kinds: {},
    standards: {},
    records: {},
    standardId: {},
    kind: {},
    supersedes: {},
    accept: {},
    idPrefix: {}
  },
  emits: ["done"],
  setup(__props, { emit: __emit }) {
    const props = __props;
    usePage().props.admin.prefix;
    const id = (s) => `${props.idPrefix ?? "ev"}-${s}`;
    const form = useForm({
      kind: props.kind ?? "",
      title: props.supersedes?.title ?? "",
      standard_id: props.standardId ?? null,
      compliance_record_id: null,
      supersedes_id: props.supersedes?.id ?? null,
      assessed_on: "",
      agency: "",
      responsible_officer: "",
      notes: "",
      file: null
    });
    watch(() => props.supersedes, (s) => {
      form.supersedes_id = s?.id ?? null;
      if (s) form.title = s.title;
    });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<form${ssrRenderAttrs(mergeProps({ class: "grid gap-3 sm:grid-cols-2" }, _attrs))}>`);
      if (__props.supersedes) {
        _push(`<p class="sm:col-span-2 rounded-sm bg-paper p-2 text-sm" role="status"> Uploading <strong>version ${ssrInterpolate(__props.supersedes.version + 1)}</strong> of “${ssrInterpolate(__props.supersedes.title)}”. Version ${ssrInterpolate(__props.supersedes.version)} stays available. </p>`);
      } else {
        _push(`<!---->`);
      }
      if (!__props.supersedes) {
        _push(`<div><label${ssrRenderAttr("for", id("kind"))} class="field-label">Type of evidence</label><select${ssrRenderAttr("id", id("kind"))} class="field" required${ssrRenderAttr("aria-invalid", !!unref(form).errors.kind)}><option value="" disabled${ssrIncludeBooleanAttr(Array.isArray(unref(form).kind) ? ssrLooseContain(unref(form).kind, "") : ssrLooseEqual(unref(form).kind, "")) ? " selected" : ""}>Choose…</option><!--[-->`);
        ssrRenderList(__props.kinds, (l, k) => {
          _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(unref(form).kind) ? ssrLooseContain(unref(form).kind, k) : ssrLooseEqual(unref(form).kind, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
        });
        _push(`<!--]--></select>`);
        if (unref(form).errors.kind) {
          _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.kind)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div><label${ssrRenderAttr("for", id("title"))} class="field-label">Title</label><input${ssrRenderAttr("id", id("title"))}${ssrRenderAttr("value", unref(form).title)} class="field" required maxlength="255"${ssrRenderAttr("aria-invalid", !!unref(form).errors.title)}>`);
      if (unref(form).errors.title) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.title)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div>`);
      if (__props.standards && !__props.supersedes) {
        _push(`<div><label${ssrRenderAttr("for", id("std"))} class="field-label">Related standard</label><select${ssrRenderAttr("id", id("std"))} class="field"><option${ssrRenderAttr("value", null)}${ssrIncludeBooleanAttr(Array.isArray(unref(form).standard_id) ? ssrLooseContain(unref(form).standard_id, null) : ssrLooseEqual(unref(form).standard_id, null)) ? " selected" : ""}>— none —</option><!--[-->`);
        ssrRenderList(__props.standards, (l, k) => {
          _push(`<option${ssrRenderAttr("value", Number(k))}${ssrIncludeBooleanAttr(Array.isArray(unref(form).standard_id) ? ssrLooseContain(unref(form).standard_id, Number(k)) : ssrLooseEqual(unref(form).standard_id, Number(k))) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
        });
        _push(`<!--]--></select></div>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.records && !__props.supersedes) {
        _push(`<div><label${ssrRenderAttr("for", id("rec"))} class="field-label">Related finding / corrective action</label><select${ssrRenderAttr("id", id("rec"))} class="field"><option${ssrRenderAttr("value", null)}${ssrIncludeBooleanAttr(Array.isArray(unref(form).compliance_record_id) ? ssrLooseContain(unref(form).compliance_record_id, null) : ssrLooseEqual(unref(form).compliance_record_id, null)) ? " selected" : ""}>— none —</option><!--[-->`);
        ssrRenderList(__props.records, (l, k) => {
          _push(`<option${ssrRenderAttr("value", Number(k))}${ssrIncludeBooleanAttr(Array.isArray(unref(form).compliance_record_id) ? ssrLooseContain(unref(form).compliance_record_id, Number(k)) : ssrLooseEqual(unref(form).compliance_record_id, Number(k))) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
        });
        _push(`<!--]--></select></div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div><label${ssrRenderAttr("for", id("date"))} class="field-label">Assessment / report date</label><input${ssrRenderAttr("id", id("date"))}${ssrRenderAttr("value", unref(form).assessed_on)} type="date" class="field"></div><div><label${ssrRenderAttr("for", id("agency"))} class="field-label">Agency / auditor</label><input${ssrRenderAttr("id", id("agency"))}${ssrRenderAttr("value", unref(form).agency)} class="field" maxlength="255"></div><div><label${ssrRenderAttr("for", id("officer"))} class="field-label">Responsible officer</label><input${ssrRenderAttr("id", id("officer"))}${ssrRenderAttr("value", unref(form).responsible_officer)} class="field" maxlength="255"></div><div class="sm:col-span-2"><label${ssrRenderAttr("for", id("notes"))} class="field-label">Notes</label><textarea${ssrRenderAttr("id", id("notes"))} rows="2" class="field" maxlength="4000">${ssrInterpolate(unref(form).notes)}</textarea></div><div class="sm:col-span-2"><label${ssrRenderAttr("for", id("file"))} class="field-label">File</label><input${ssrRenderAttr("id", id("file"))} type="file" class="field" required${ssrRenderAttr("accept", __props.accept ?? ".pdf,.docx,.xlsx,.odt,.ods,.csv,.txt,.png,.jpg,.jpeg")}${ssrRenderAttr("aria-describedby", id("fh"))}${ssrRenderAttr("aria-invalid", !!unref(form).errors.file)}><p${ssrRenderAttr("id", id("fh"))} class="mt-1 text-xs text-ink-muted">Stored privately, scanned for malware and fingerprinted (SHA-256). Certificates must be PDF.</p>`);
      if (unref(form).errors.file) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.file)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div class="sm:col-span-2"><button class="btn btn-primary"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""}>${ssrInterpolate(__props.supersedes ? "Upload new version" : "Upload evidence")}</button></div></form>`);
    };
  }
});
const _sfc_setup$N = _sfc_main$N.setup;
_sfc_main$N.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Admin/EvidenceUpload.vue");
  return _sfc_setup$N ? _sfc_setup$N(props, ctx) : void 0;
};
const _sfc_main$M = /* @__PURE__ */ defineComponent({
  __name: "Edit",
  __ssrInlineRender: true,
  props: {
    standard: {},
    requirements: {},
    evidence: {},
    certificates: {},
    records: {},
    history: {},
    revisions: {},
    checks: {},
    options: {},
    can: {}
  },
  setup(__props) {
    const props = __props;
    const p = usePage().props.admin.prefix;
    const s = props.standard;
    const isNew = !s;
    const displayOnly = !props.can.manage && props.can.display;
    const lock = (field) => !props.can.manage && !(props.can.display && ["short_name", "description", "display_order", "show_in_footer", "show_on_page", "details_url"].includes(field));
    const form = useForm({
      key: "",
      name: s?.name ?? "",
      short_name: s?.short_name ?? "",
      issuing_authority: s?.issuing_authority ?? "",
      version: s?.version ?? "",
      category: s?.category ?? "government",
      jurisdiction: s?.jurisdiction ?? "india",
      applicability: s?.applicability ?? "mandatory",
      applicability_note: s?.applicability_note ?? "",
      description: s?.description ?? "",
      compliance_status: s?.compliance_status ?? "not_verified",
      effective_on: s?.effective_on ?? "",
      verification_url: s?.verification_url ?? "",
      details_url: s?.details_url ?? "",
      display_order: s?.display_order ?? 100,
      show_in_footer: s?.show_in_footer ?? false,
      show_on_page: s?.show_on_page ?? true,
      show_badge: s?.show_badge ?? false,
      badge_media_id: s?.badge_media_id ?? null,
      badge_authorisation: s?.badge_authorisation ?? "",
      certificate_public: s?.certificate_public ?? false,
      internal_remarks: s?.internal_remarks ?? "",
      publication_mode: s?.publication_mode ?? "manual"
    });
    const reqFilter = ref("all");
    const reqs = computed(() => (props.requirements ?? []).filter((r) => reqFilter.value === "all" || reqFilter.value === "open" && r.obligation !== "recommended" && !["implemented", "not_applicable"].includes(r.status) || reqFilter.value === "unreviewed" && !r.reviewed_at));
    const openCount = computed(() => (props.requirements ?? []).filter((r) => r.obligation !== "recommended" && !["implemented", "not_applicable"].includes(r.status)).length);
    const editing = ref(null);
    const reqForm = useForm({ ref: "", title: "", obligation: "mandatory", condition_note: "", status: "not_assessed", implementation: "", check_key: "" });
    const newReq = useForm({ ref: "", title: "", obligation: "mandatory", condition_note: "", status: "not_assessed", implementation: "", check_key: null });
    const verifyForm = useForm({ note: "" });
    const certForm = useForm({
      certification_status: s?.certification_status ?? "none",
      certificate_evidence_id: s?.certificate_evidence_id ?? null,
      certificate_reference: s?.certificate_reference ?? "",
      certifying_body: s?.certifying_body ?? "",
      certified_on: s?.certified_on ?? "",
      expires_on: s?.expires_on ?? "",
      approved_by: "",
      approval_reference: "",
      note: "",
      confirm: false
    });
    const formal = computed(() => ["certified", "assessed"].includes(certForm.certification_status));
    const publicLabel = (d) => {
      if (!d) return "Not shown";
      const valid = ["certified", "assessed"].includes(d.certification_status) && (!d.expires_on || new Date(d.expires_on) >= new Date((/* @__PURE__ */ new Date()).toDateString()));
      if (valid) return d.certification_status === "certified" ? "Certified by " + (d.certifying_body ?? "…") : "Assessed by " + (d.certifying_body ?? "…");
      if (d.certification_status === "assessment_in_progress") return "Assessment in progress" + (d.compliance_status === "compliant" ? " (also listed as “Compliant with”)" : "");
      return d.compliance_status === "compliant" ? "Compliant with" : "Listed on the compliance page only, as “" + props.options.compliance[d.compliance_status] + "”";
    };
    const newVersionOf = ref(null);
    const uploadKind = ref(null);
    const showUpload = ref(false);
    const fmtSize = (n) => n > 1048576 ? (n / 1048576).toFixed(1) + " MB" : Math.ceil(n / 1024) + " KB";
    const fmtVal = (v) => v === null || v === void 0 || v === "" ? "—" : typeof v === "object" ? JSON.stringify(v) : String(v);
    const sections = isNew ? [] : [
      ["details", "Details"],
      ["requirements", "Requirements"],
      ["verification", "Verification"],
      ["certification", "Certification"],
      ["publication", "Publication"],
      ["evidence", "Evidence"],
      ["findings", "Findings"],
      ["history", "History"]
    ];
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), {
        title: `${unref(s)?.short_name ?? "New standard"} · Compliance · HRI Admin`
      }, null, _parent));
      _push(`<p class="text-sm">`);
      _push(ssrRenderComponent(unref(Link), {
        href: `${unref(p)}/compliance`,
        class: "link"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`← Compliance &amp; certifications`);
          } else {
            return [
              createTextVNode("← Compliance & certifications")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</p><h1 class="mt-2 font-serif text-3xl">${ssrInterpolate(unref(s)?.name ?? "Add a standard")}</h1>`);
      if (unref(s)) {
        _push(`<div class="mt-2 flex flex-wrap gap-2 text-sm"><span class="${ssrRenderClass([unref(tag), unref(tone)[unref(s).compliance_status]])}">${ssrInterpolate(__props.options.compliance[unref(s).compliance_status])}</span><span class="${ssrRenderClass([unref(tag), unref(tone)[unref(s).expired ? "expired" : unref(s).certification_status]])}">${ssrInterpolate(unref(s).expired ? "Certificate expired" : __props.options.certification[unref(s).certification_status])}</span>`);
        if (unref(s).has_unpublished_changes) {
          _push(`<span class="${ssrRenderClass([unref(tag), unref(tone).partial])}">Unpublished changes</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div>`);
      } else {
        _push(`<!---->`);
      }
      if (unref(sections).length) {
        _push(`<nav aria-label="Sections of this record" class="mt-4 flex flex-wrap gap-x-4 gap-y-1 border-b border-rule pb-3 text-sm"><!--[-->`);
        ssrRenderList(unref(sections), ([id, l]) => {
          _push(`<a${ssrRenderAttr("href", `#${id}`)} class="link">${ssrInterpolate(l)}</a>`);
        });
        _push(`<!--]--></nav>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<form id="details" class="card mt-6 scroll-mt-24 p-5" aria-labelledby="h-details"><h2 id="h-details" class="font-serif text-xl">Details</h2>`);
      if (unref(displayOnly)) {
        _push(`<p class="mt-1 text-sm text-ink-muted">You can change the public wording, order and visibility. Other fields are managed by the Compliance Administrator.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="mt-4 grid gap-4 md:grid-cols-2">`);
      if (isNew) {
        _push(`<div><label for="key" class="field-label">Key (permanent, used in links)</label><input id="key"${ssrRenderAttr("value", unref(form).key)} class="field" required pattern="[a-z0-9][a-z0-9\\-]*" maxlength="64" aria-describedby="key-h"${ssrRenderAttr("aria-invalid", !!unref(form).errors.key)}><p id="key-h" class="mt-1 text-xs text-ink-muted">Lower-case letters, digits and hyphens, e.g. <code>iso-27001</code>.</p>`);
        if (unref(form).errors.key) {
          _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.key)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div><label for="name" class="field-label">Standard or certification name</label><input id="name"${ssrRenderAttr("value", unref(form).name)} class="field" required maxlength="255"${ssrIncludeBooleanAttr(lock("name")) ? " disabled" : ""}>`);
      if (unref(form).errors.name) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.name)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div><label for="short" class="field-label">Display name (footer)</label><input id="short"${ssrRenderAttr("value", unref(form).short_name)} class="field" required maxlength="120"${ssrIncludeBooleanAttr(lock("short_name")) ? " disabled" : ""}>`);
      if (unref(form).errors.short_name) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.short_name)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div><label for="auth" class="field-label">Issuing authority / standards organisation</label><input id="auth"${ssrRenderAttr("value", unref(form).issuing_authority)} class="field" maxlength="255"${ssrIncludeBooleanAttr(lock("issuing_authority")) ? " disabled" : ""}></div><div><label for="ver" class="field-label">Version</label><input id="ver"${ssrRenderAttr("value", unref(form).version)} class="field" maxlength="120"${ssrIncludeBooleanAttr(lock("version")) ? " disabled" : ""}></div><div><label for="cat" class="field-label">Compliance category</label><select id="cat" class="field"${ssrIncludeBooleanAttr(lock("category")) ? " disabled" : ""}><!--[-->`);
      ssrRenderList(__props.options.categories, (l, k) => {
        _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(unref(form).category) ? ssrLooseContain(unref(form).category, k) : ssrLooseEqual(unref(form).category, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
      });
      _push(`<!--]--></select></div><div><label for="app" class="field-label">Applicability to HRI</label><select id="app" class="field"${ssrIncludeBooleanAttr(lock("applicability")) ? " disabled" : ""}><!--[-->`);
      ssrRenderList(__props.options.applicability, (l, k) => {
        _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(unref(form).applicability) ? ssrLooseContain(unref(form).applicability, k) : ssrLooseEqual(unref(form).applicability, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
      });
      _push(`<!--]--></select></div><div><label for="jur" class="field-label">Jurisdiction</label><select id="jur" class="field"${ssrIncludeBooleanAttr(lock("jurisdiction")) ? " disabled" : ""}><option value="india"${ssrIncludeBooleanAttr(Array.isArray(unref(form).jurisdiction) ? ssrLooseContain(unref(form).jurisdiction, "india") : ssrLooseEqual(unref(form).jurisdiction, "india")) ? " selected" : ""}>Government of India</option><option value="international"${ssrIncludeBooleanAttr(Array.isArray(unref(form).jurisdiction) ? ssrLooseContain(unref(form).jurisdiction, "international") : ssrLooseEqual(unref(form).jurisdiction, "international")) ? " selected" : ""}>International</option></select></div><div class="md:col-span-2"><label for="appn" class="field-label">Why it applies (internal)</label><textarea id="appn" rows="2" class="field" maxlength="2000"${ssrIncludeBooleanAttr(lock("applicability_note")) ? " disabled" : ""}>${ssrInterpolate(unref(form).applicability_note)}</textarea></div><div class="md:col-span-2"><label for="desc" class="field-label">Public description</label><textarea id="desc" rows="3" class="field" maxlength="2000"${ssrIncludeBooleanAttr(lock("description")) ? " disabled" : ""}>${ssrInterpolate(unref(form).description)}</textarea></div>`);
      if (!isNew) {
        _push(`<div><label for="cs" class="field-label">Compliance status</label><select id="cs" class="field"${ssrIncludeBooleanAttr(lock("compliance_status")) ? " disabled" : ""} aria-describedby="cs-h"><option value="not_verified"${ssrIncludeBooleanAttr(Array.isArray(unref(form).compliance_status) ? ssrLooseContain(unref(form).compliance_status, "not_verified") : ssrLooseEqual(unref(form).compliance_status, "not_verified")) ? " selected" : ""}>${ssrInterpolate(__props.options.compliance.not_verified)}</option><option value="in_progress"${ssrIncludeBooleanAttr(Array.isArray(unref(form).compliance_status) ? ssrLooseContain(unref(form).compliance_status, "in_progress") : ssrLooseEqual(unref(form).compliance_status, "in_progress")) ? " selected" : ""}>${ssrInterpolate(__props.options.compliance.in_progress)}</option><option value="compliant" disabled${ssrIncludeBooleanAttr(Array.isArray(unref(form).compliance_status) ? ssrLooseContain(unref(form).compliance_status, "compliant") : ssrLooseEqual(unref(form).compliance_status, "compliant")) ? " selected" : ""}>${ssrInterpolate(__props.options.compliance.compliant)} — use “Record internal verification”</option></select><p id="cs-h" class="mt-1 text-xs text-ink-muted">You can downgrade a standard here at any time. Upgrading to “Compliant” needs the verification procedure below.</p>`);
        if (unref(form).errors.compliance_status) {
          _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.compliance_status)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div><label for="eff" class="field-label">Effective date</label><input id="eff"${ssrRenderAttr("value", unref(form).effective_on)} type="date" class="field"${ssrIncludeBooleanAttr(lock("effective_on")) ? " disabled" : ""}></div><div><label for="vurl" class="field-label">Verification URL (issuer&#39;s register)</label><input id="vurl"${ssrRenderAttr("value", unref(form).verification_url)} type="url" class="field" placeholder="https://"${ssrIncludeBooleanAttr(lock("verification_url")) ? " disabled" : ""}>`);
      if (unref(form).errors.verification_url) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.verification_url)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div><label for="durl" class="field-label">Link to more information</label><input id="durl"${ssrRenderAttr("value", unref(form).details_url)} class="field" placeholder="/accessibility-statement/ or https://…"${ssrIncludeBooleanAttr(lock("details_url")) ? " disabled" : ""}>`);
      if (unref(form).errors.details_url) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.details_url)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div><label for="ord" class="field-label">Display order</label><input id="ord"${ssrRenderAttr("value", unref(form).display_order)} type="number" min="0" class="field"${ssrIncludeBooleanAttr(lock("display_order")) ? " disabled" : ""}></div><fieldset class="md:col-span-2"><legend class="field-label">Public visibility</legend><label class="mr-6 inline-flex items-center gap-2"><input${ssrIncludeBooleanAttr(Array.isArray(unref(form).show_in_footer) ? ssrLooseContain(unref(form).show_in_footer, null) : unref(form).show_in_footer) ? " checked" : ""} type="checkbox"${ssrIncludeBooleanAttr(lock("show_in_footer")) ? " disabled" : ""}> Show in the footer</label><label class="mr-6 inline-flex items-center gap-2"><input${ssrIncludeBooleanAttr(Array.isArray(unref(form).show_on_page) ? ssrLooseContain(unref(form).show_on_page, null) : unref(form).show_on_page) ? " checked" : ""} type="checkbox"${ssrIncludeBooleanAttr(lock("show_on_page")) ? " disabled" : ""}> Show on the compliance page</label><label class="inline-flex items-center gap-2"><input${ssrIncludeBooleanAttr(Array.isArray(unref(form).certificate_public) ? ssrLooseContain(unref(form).certificate_public, null) : unref(form).certificate_public) ? " checked" : ""} type="checkbox"${ssrIncludeBooleanAttr(lock("certificate_public")) ? " disabled" : ""}> Offer the certificate PDF for public download</label><p class="mt-1 text-xs text-ink-muted">The footer only ever lists a standard once it is verified or formally certified/assessed and published, whatever is ticked here.</p></fieldset>`);
      if (__props.can.manage) {
        _push(`<fieldset class="md:col-span-2 border-t border-rule pt-4"><legend class="field-label">Certification mark / badge</legend><label class="inline-flex items-center gap-2"><input${ssrIncludeBooleanAttr(Array.isArray(unref(form).show_badge) ? ssrLooseContain(unref(form).show_badge, null) : unref(form).show_badge) ? " checked" : ""} type="checkbox"> Display the mark next to a valid certificate</label><div class="mt-3 grid gap-4 md:grid-cols-2">`);
        _push(ssrRenderComponent(_sfc_main$O, {
          id: "badge",
          modelValue: unref(form).badge_media_id,
          "onUpdate:modelValue": ($event) => unref(form).badge_media_id = $event,
          label: "Badge image (from the media library)",
          category: "general",
          error: unref(form).errors.badge_media_id
        }, null, _parent));
        _push(`<div><label for="bauth" class="field-label">Authorisation to use the mark</label><input id="bauth"${ssrRenderAttr("value", unref(form).badge_authorisation)} class="field" maxlength="255" aria-describedby="bauth-h"><p id="bauth-h" class="mt-1 text-xs text-ink-muted">Required to display any logo or mark: letter, licence or terms reference from the issuing body. Upload the document as evidence of type “Authorisation”.</p>`);
        if (unref(form).errors.badge_authorisation) {
          _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.badge_authorisation)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div></div></fieldset>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.can.manage) {
        _push(`<div class="md:col-span-2"><label for="rem" class="field-label">Internal administrative remarks (never public)</label><textarea id="rem" rows="3" class="field" maxlength="5000">${ssrInterpolate(unref(form).internal_remarks)}</textarea></div>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.can.publish) {
        _push(`<fieldset class="md:col-span-2"><legend class="field-label">Publication workflow</legend><label class="mr-6 inline-flex items-center gap-2"><input${ssrIncludeBooleanAttr(ssrLooseEqual(unref(form).publication_mode, "manual")) ? " checked" : ""} type="radio" value="manual"> Manual: changes go live when published</label><label class="inline-flex items-center gap-2"><input${ssrIncludeBooleanAttr(ssrLooseEqual(unref(form).publication_mode, "auto")) ? " checked" : ""} type="radio" value="auto"> Automatic: saved changes go live immediately</label>`);
        if (unref(form).errors.publication_mode) {
          _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.publication_mode)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</fieldset>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div class="mt-5 flex flex-wrap items-center gap-3">`);
      if (__props.can.display || isNew) {
        _push(`<button class="btn btn-primary"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""}>${ssrInterpolate(isNew ? "Add standard" : "Save")}</button>`);
      } else {
        _push(`<!---->`);
      }
      if (!isNew && __props.can.manage) {
        _push(`<button type="button" class="btn btn-ghost text-alert">Remove from register</button>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div></form>`);
      if (unref(s)) {
        _push(`<!--[--><section id="requirements" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-req"><div class="flex flex-wrap items-baseline justify-between gap-3"><h2 id="h-req" class="font-serif text-xl">Applicable requirements</h2><div role="group" aria-label="Filter requirements" class="flex gap-1 text-sm"><!--[-->`);
        ssrRenderList(["all", "open", "unreviewed"], (f) => {
          _push(`<button type="button" class="${ssrRenderClass([reqFilter.value === f ? "btn-primary" : "btn-ghost", "btn !px-3 !py-1"])}"${ssrRenderAttr("aria-pressed", reqFilter.value === f)}>${ssrInterpolate(f === "all" ? "All" : f === "open" ? `Open mandatory (${openCount.value})` : "Not reviewed")}</button>`);
        });
        _push(`<!--]--></div></div><p class="mt-1 text-sm text-ink-muted">Mandatory and conditional requirements must each be implemented or ruled not applicable before the standard can be verified. Recommended items are good practice.</p><div class="mt-3 overflow-x-auto"><table class="w-full text-left text-sm"><caption class="sr-only">Requirements of ${ssrInterpolate(unref(s).short_name)}</caption><thead class="text-xs uppercase tracking-wider text-ink-muted"><tr><th scope="col" class="p-2">Ref</th><th scope="col" class="p-2">Requirement</th><th scope="col" class="p-2">Obligation</th><th scope="col" class="p-2">Status</th><th scope="col" class="p-2">Review</th><th scope="col" class="p-2"><span class="sr-only">Actions</span></th></tr></thead><tbody class="divide-y divide-rule align-top"><!--[-->`);
        ssrRenderList(reqs.value, (r) => {
          _push(`<!--[--><tr><td class="whitespace-nowrap p-2 font-mono text-xs">${ssrInterpolate(r.ref)}</td><td class="p-2">${ssrInterpolate(r.title)} `);
          if (r.condition_note) {
            _push(`<span class="block text-xs text-ink-muted">Condition: ${ssrInterpolate(r.condition_note)}</span>`);
          } else {
            _push(`<!---->`);
          }
          if (r.implementation) {
            _push(`<span class="block text-xs text-ink-muted">${ssrInterpolate(r.implementation)}</span>`);
          } else {
            _push(`<!---->`);
          }
          if (r.check_key) {
            _push(`<span class="mt-1 block text-xs">Automated check: ${ssrInterpolate(__props.options.checks[r.check_key])} `);
            if (__props.checks?.[r.check_key]) {
              _push(`<span class="${ssrRenderClass([[unref(tag), unref(tone)[__props.checks[r.check_key].status]], "uppercase"])}">${ssrInterpolate(__props.checks[r.check_key].status)}</span>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</span>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</td><td class="p-2">${ssrInterpolate(__props.options.obligations[r.obligation])}</td><td class="p-2">`);
          if (__props.can.manage) {
            _push(`<label class="sr-only"${ssrRenderAttr("for", `st-${r.id}`)}>Status of ${ssrInterpolate(r.ref)}</label>`);
          } else {
            _push(`<!---->`);
          }
          if (__props.can.manage) {
            _push(`<select${ssrRenderAttr("id", `st-${r.id}`)}${ssrRenderAttr("value", r.status)} class="field !py-1 text-xs"><!--[-->`);
            ssrRenderList(__props.options.requirementStatuses, (l, k) => {
              _push(`<option${ssrRenderAttr("value", k)}>${ssrInterpolate(l)}</option>`);
            });
            _push(`<!--]--></select>`);
          } else {
            _push(`<span class="${ssrRenderClass([unref(tag), unref(tone)[r.status]])}">${ssrInterpolate(__props.options.requirementStatuses[r.status])}</span>`);
          }
          _push(`</td><td class="p-2 text-xs">`);
          if (r.reviewed_at) {
            _push(`<!--[-->${ssrInterpolate(r.reviewer)}<br>${ssrInterpolate(unref(date)(r.reviewed_at))}<!--]-->`);
          } else if (__props.can.verify) {
            _push(`<button type="button" class="link">Mark reviewed</button>`);
          } else {
            _push(`<span class="text-ink-muted">Not reviewed</span>`);
          }
          _push(`</td><td class="whitespace-nowrap p-2 text-xs">`);
          if (__props.can.manage) {
            _push(`<button type="button" class="link"${ssrRenderAttr("aria-expanded", editing.value === r.id)}>Edit</button>`);
          } else {
            _push(`<!---->`);
          }
          if (__props.can.manage) {
            _push(`<button type="button" class="link ml-2 text-alert">Remove</button>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</td></tr>`);
          if (editing.value === r.id) {
            _push(`<tr><td colspan="6" class="bg-paper p-3"><form class="grid gap-3 md:grid-cols-4"><div><label${ssrRenderAttr("for", `rr-${r.id}`)} class="field-label">Ref</label><input${ssrRenderAttr("id", `rr-${r.id}`)}${ssrRenderAttr("value", unref(reqForm).ref)} class="field" maxlength="48"></div><div class="md:col-span-3"><label${ssrRenderAttr("for", `rt-${r.id}`)} class="field-label">Requirement</label><input${ssrRenderAttr("id", `rt-${r.id}`)}${ssrRenderAttr("value", unref(reqForm).title)} class="field" required maxlength="500"></div><div><label${ssrRenderAttr("for", `ro-${r.id}`)} class="field-label">Obligation</label><select${ssrRenderAttr("id", `ro-${r.id}`)} class="field"><!--[-->`);
            ssrRenderList(__props.options.obligations, (l, k) => {
              _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(unref(reqForm).obligation) ? ssrLooseContain(unref(reqForm).obligation, k) : ssrLooseEqual(unref(reqForm).obligation, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
            });
            _push(`<!--]--></select></div><div><label${ssrRenderAttr("for", `rs-${r.id}`)} class="field-label">Status</label><select${ssrRenderAttr("id", `rs-${r.id}`)} class="field"><!--[-->`);
            ssrRenderList(__props.options.requirementStatuses, (l, k) => {
              _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(unref(reqForm).status) ? ssrLooseContain(unref(reqForm).status, k) : ssrLooseEqual(unref(reqForm).status, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
            });
            _push(`<!--]--></select></div><div><label${ssrRenderAttr("for", `rc-${r.id}`)} class="field-label">Automated check</label><select${ssrRenderAttr("id", `rc-${r.id}`)} class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(unref(reqForm).check_key) ? ssrLooseContain(unref(reqForm).check_key, "") : ssrLooseEqual(unref(reqForm).check_key, "")) ? " selected" : ""}>— none —</option><!--[-->`);
            ssrRenderList(__props.options.checks, (l, k) => {
              _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(unref(reqForm).check_key) ? ssrLooseContain(unref(reqForm).check_key, k) : ssrLooseEqual(unref(reqForm).check_key, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
            });
            _push(`<!--]--></select></div><div><label${ssrRenderAttr("for", `rn-${r.id}`)} class="field-label">Condition (if conditional)</label><input${ssrRenderAttr("id", `rn-${r.id}`)}${ssrRenderAttr("value", unref(reqForm).condition_note)} class="field" maxlength="255"></div><div class="md:col-span-4"><label${ssrRenderAttr("for", `ri-${r.id}`)} class="field-label">How and where it is met / what remains</label><textarea${ssrRenderAttr("id", `ri-${r.id}`)} rows="2" class="field" maxlength="4000">${ssrInterpolate(unref(reqForm).implementation)}</textarea></div><div class="md:col-span-4 flex gap-2"><button class="btn btn-primary"${ssrIncludeBooleanAttr(unref(reqForm).processing) ? " disabled" : ""}>Save requirement</button><button type="button" class="btn btn-ghost">Cancel</button></div><p class="md:col-span-4 text-xs text-ink-muted">Saving a change clears the previous review, so a reviewer must look at it again.</p></form></td></tr>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<!--]-->`);
        });
        _push(`<!--]-->`);
        if (!reqs.value.length) {
          _push(`<tr><td colspan="6" class="p-3 text-ink-muted">No requirements in this view.</td></tr>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</tbody></table></div>`);
        if (__props.can.manage) {
          _push(`<details class="mt-4"><summary class="cursor-pointer text-sm font-medium">Add a requirement</summary><form class="mt-3 grid gap-3 md:grid-cols-4"><div><label for="nr" class="field-label">Ref</label><input id="nr"${ssrRenderAttr("value", unref(newReq).ref)} class="field" maxlength="48"></div><div class="md:col-span-3"><label for="nt" class="field-label">Requirement</label><input id="nt"${ssrRenderAttr("value", unref(newReq).title)} class="field" required maxlength="500">`);
          if (unref(newReq).errors.title) {
            _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(newReq).errors.title)}</p>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</div><div><label for="no" class="field-label">Obligation</label><select id="no" class="field"><!--[-->`);
          ssrRenderList(__props.options.obligations, (l, k) => {
            _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(unref(newReq).obligation) ? ssrLooseContain(unref(newReq).obligation, k) : ssrLooseEqual(unref(newReq).obligation, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
          });
          _push(`<!--]--></select></div><div><label for="ns" class="field-label">Status</label><select id="ns" class="field"><!--[-->`);
          ssrRenderList(__props.options.requirementStatuses, (l, k) => {
            _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(unref(newReq).status) ? ssrLooseContain(unref(newReq).status, k) : ssrLooseEqual(unref(newReq).status, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
          });
          _push(`<!--]--></select></div><div class="md:col-span-2"><label for="ni" class="field-label">Implementation note</label><input id="ni"${ssrRenderAttr("value", unref(newReq).implementation)} class="field" maxlength="4000"></div><div><button class="btn btn-primary"${ssrIncludeBooleanAttr(unref(newReq).processing) ? " disabled" : ""}>Add</button></div></form></details>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</section><section id="verification" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-ver"><h2 id="h-ver" class="font-serif text-xl">Internal verification — “Compliant with”</h2><p class="mt-1 text-sm text-ink-muted">Records that HRI has implemented the standard&#39;s applicable requirements and checked them. This is a self-declaration. It is <strong>not</strong> a certification and never changes the certification status.</p>`);
        if (unref(s).last_verified_on) {
          _push(`<p class="mt-3 text-sm">Last verified ${ssrInterpolate(unref(date)(unref(s).last_verified_on))} by ${ssrInterpolate(unref(s).verifier ?? "—")}.`);
          if (unref(s).verification_note) {
            _push(`<span class="block text-ink-muted">“${ssrInterpolate(unref(s).verification_note)}”</span>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</p>`);
        } else {
          _push(`<!---->`);
        }
        if (openCount.value) {
          _push(`<p class="mt-3 text-sm text-alert" role="status">${ssrInterpolate(openCount.value)} mandatory or conditional requirement(s) are still open, so the standard cannot be verified yet.</p>`);
        } else {
          _push(`<!---->`);
        }
        if (__props.can.verify) {
          _push(`<form class="mt-3"><label for="vn" class="field-label">Verification note (method, scope, who checked)</label><textarea id="vn" rows="3" class="field" required minlength="10" maxlength="2000"${ssrRenderAttr("aria-invalid", !!(unref(verifyForm).errors.note || unref(verifyForm).errors.verify))}>${ssrInterpolate(unref(verifyForm).note)}</textarea>`);
          if (unref(verifyForm).errors.note) {
            _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(verifyForm).errors.note)}</p>`);
          } else {
            _push(`<!---->`);
          }
          if (unref(verifyForm).errors.verify) {
            _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(verifyForm).errors.verify)}</p>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<button class="btn btn-primary mt-3"${ssrIncludeBooleanAttr(unref(verifyForm).processing || openCount.value > 0) ? " disabled" : ""}>Record internal verification</button><p class="mt-1 text-xs text-ink-muted">You will be asked for your authenticator code.</p></form>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</section><section id="certification" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-cert"><h2 id="h-cert" class="font-serif text-xl">Formal certification or independent assessment</h2><dl class="mt-3 grid gap-x-6 gap-y-2 text-sm sm:grid-cols-2 lg:grid-cols-3"><div><dt class="text-ink-muted">Status</dt><dd><span class="${ssrRenderClass([unref(tag), unref(tone)[unref(s).expired ? "expired" : unref(s).certification_status]])}">${ssrInterpolate(unref(s).expired ? "Expired" : __props.options.certification[unref(s).certification_status])}</span></dd></div><div><dt class="text-ink-muted">Certifying / assessing body</dt><dd>${ssrInterpolate(unref(s).certifying_body ?? "—")}</dd></div><div><dt class="text-ink-muted">Certificate reference</dt><dd>${ssrInterpolate(unref(s).certificate_reference ?? "—")}</dd></div><div><dt class="text-ink-muted">Certification date</dt><dd>${ssrInterpolate(unref(date)(unref(s).certified_on))}</dd></div><div><dt class="text-ink-muted">Valid until</dt><dd>${ssrInterpolate(unref(date)(unref(s).expires_on))}</dd></div>`);
        if (unref(s).certification_approval) {
          _push(`<div><dt class="text-ink-muted">Approval</dt><dd>${ssrInterpolate(unref(s).certification_approval.approved_by)}`);
          if (unref(s).certification_approval.approval_reference) {
            _push(`<!--[--> (${ssrInterpolate(unref(s).certification_approval.approval_reference)})<!--]-->`);
          } else {
            _push(`<!---->`);
          }
          _push(`, recorded by ${ssrInterpolate(unref(s).certification_approval.recorded_by)} on ${ssrInterpolate(unref(when)(unref(s).certification_approval.recorded_at))}</dd></div>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</dl>`);
        if (__props.can.certify) {
          _push(`<form class="mt-5 grid gap-4 border-t border-rule pt-4 md:grid-cols-2"><div><label for="cst" class="field-label">New certification status</label><select id="cst" class="field"><!--[-->`);
          ssrRenderList(__props.options.certification, (l, k) => {
            _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(unref(certForm).certification_status) ? ssrLooseContain(unref(certForm).certification_status, k) : ssrLooseEqual(unref(certForm).certification_status, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
          });
          _push(`<!--]--></select></div>`);
          if (formal.value || unref(certForm).certification_status === "assessment_in_progress") {
            _push(`<div><label for="cb" class="field-label">Certifying / assessing body</label><input id="cb"${ssrRenderAttr("value", unref(certForm).certifying_body)} class="field" maxlength="255" required>`);
            if (unref(certForm).errors.certifying_body) {
              _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(certForm).errors.certifying_body)}</p>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</div>`);
          } else {
            _push(`<!---->`);
          }
          if (formal.value) {
            _push(`<!--[--><div class="md:col-span-2"><label for="cev" class="field-label">Certificate or assessment document</label><select id="cev" class="field" required aria-describedby="cev-h"><option${ssrRenderAttr("value", null)} disabled${ssrIncludeBooleanAttr(Array.isArray(unref(certForm).certificate_evidence_id) ? ssrLooseContain(unref(certForm).certificate_evidence_id, null) : ssrLooseEqual(unref(certForm).certificate_evidence_id, null)) ? " selected" : ""}>Choose an uploaded certificate…</option><!--[-->`);
            ssrRenderList(__props.certificates, (c) => {
              _push(`<option${ssrRenderAttr("value", c.id)}${ssrIncludeBooleanAttr(Array.isArray(unref(certForm).certificate_evidence_id) ? ssrLooseContain(unref(certForm).certificate_evidence_id, c.id) : ssrLooseEqual(unref(certForm).certificate_evidence_id, c.id)) ? " selected" : ""}>${ssrInterpolate(c.title)} (v${ssrInterpolate(c.version)}${ssrInterpolate(c.agency ? ", " + c.agency : "")}${ssrInterpolate(c.assessed_on ? ", " + unref(date)(c.assessed_on) : "")})</option>`);
            });
            _push(`<!--]--></select><p id="cev-h" class="mt-1 text-xs text-ink-muted">Upload the PDF under <a href="#evidence" class="link">Evidence</a> with type “Certificate” first.</p>`);
            if (unref(certForm).errors.certificate_evidence_id) {
              _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(certForm).errors.certificate_evidence_id)}</p>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</div><div><label for="cref" class="field-label">Certificate / assessment reference number</label><input id="cref"${ssrRenderAttr("value", unref(certForm).certificate_reference)} class="field" required maxlength="255">`);
            if (unref(certForm).errors.certificate_reference) {
              _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(certForm).errors.certificate_reference)}</p>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</div><div><label for="con" class="field-label">Certification date</label><input id="con"${ssrRenderAttr("value", unref(certForm).certified_on)} type="date" class="field" required>`);
            if (unref(certForm).errors.certified_on) {
              _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(certForm).errors.certified_on)}</p>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</div><div><label for="cex" class="field-label">Expiry date (if any)</label><input id="cex"${ssrRenderAttr("value", unref(certForm).expires_on)} type="date" class="field">`);
            if (unref(certForm).errors.expires_on) {
              _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(certForm).errors.expires_on)}</p>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</div><!--]-->`);
          } else {
            _push(`<!---->`);
          }
          _push(`<div><label for="cap" class="field-label">Approved by (name and designation)</label><input id="cap"${ssrRenderAttr("value", unref(certForm).approved_by)} class="field" required minlength="3" maxlength="255">`);
          if (unref(certForm).errors.approved_by) {
            _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(certForm).errors.approved_by)}</p>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</div><div><label for="capr" class="field-label">Approval reference (office order / file no.)</label><input id="capr"${ssrRenderAttr("value", unref(certForm).approval_reference)} class="field" maxlength="255"></div><div class="md:col-span-2"><label for="cnote" class="field-label">Note</label><textarea id="cnote" rows="2" class="field" maxlength="2000">${ssrInterpolate(unref(certForm).note)}</textarea>`);
          if (unref(certForm).errors.note) {
            _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(certForm).errors.note)}</p>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</div><label class="md:col-span-2 inline-flex items-start gap-2 text-sm"><input${ssrIncludeBooleanAttr(Array.isArray(unref(certForm).confirm) ? ssrLooseContain(unref(certForm).confirm, null) : unref(certForm).confirm) ? " checked" : ""} type="checkbox" class="mt-1"><span>I confirm that this status reflects a certificate or assessment actually issued to HRI by the named body, and that the attached document is authentic.</span></label>`);
          if (unref(certForm).errors.confirm) {
            _push(`<p class="field-error md:col-span-2" role="alert">${ssrInterpolate(unref(certForm).errors.confirm)}</p>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<div class="md:col-span-2"><button class="btn btn-primary"${ssrIncludeBooleanAttr(unref(certForm).processing) ? " disabled" : ""}>Record certification status</button><span class="ml-2 text-xs text-ink-muted">Requires your authenticator code. Logged with your name, IP address and the evidence.</span></div></form>`);
        } else {
          _push(`<p class="mt-4 text-sm text-ink-muted">Only users with the certification permission can record or change a certification.</p>`);
        }
        _push(`</section><section id="publication" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-pub"><h2 id="h-pub" class="font-serif text-xl">Publication</h2><p class="mt-1 text-sm text-ink-muted">Mode: <strong>${ssrInterpolate(unref(s).publication_mode === "auto" ? "automatic" : "manual")}</strong>. `);
        if (unref(s).published_at) {
          _push(`<!--[-->Last published ${ssrInterpolate(unref(when)(unref(s).published_at))}`);
          if (unref(s).publisher) {
            _push(`<!--[--> by ${ssrInterpolate(unref(s).publisher)}<!--]-->`);
          } else {
            _push(`<!---->`);
          }
          _push(`.<!--]-->`);
        } else {
          _push(`<!--[-->Not published.<!--]-->`);
        }
        _push(`</p><div class="mt-3 grid gap-4 md:grid-cols-2"><div class="border border-rule p-3"><h3 class="text-xs uppercase tracking-wider text-ink-muted">Public website now</h3><p class="mt-1 font-medium">${ssrInterpolate(unref(s).published?.short_name ?? "—")}</p><p class="text-sm">${ssrInterpolate(publicLabel(unref(s).published))}</p><p class="text-xs text-ink-muted">${ssrInterpolate(unref(s).published?.show_in_footer ? "Footer" : "Not in footer")} · ${ssrInterpolate(unref(s).published?.show_on_page ? "Compliance page" : "Not on page")}</p></div><div class="${ssrRenderClass([unref(s).has_unpublished_changes && "border-gold", "border border-rule p-3"])}"><h3 class="text-xs uppercase tracking-wider text-ink-muted">After publishing</h3><p class="mt-1 font-medium">${ssrInterpolate(unref(s).draft.short_name)}</p><p class="text-sm">${ssrInterpolate(publicLabel(unref(s).draft))}</p><p class="text-xs text-ink-muted">${ssrInterpolate(unref(s).draft.show_in_footer ? "Footer" : "Not in footer")} · ${ssrInterpolate(unref(s).draft.show_on_page ? "Compliance page" : "Not on page")}</p></div></div>`);
        if (__props.can.publish) {
          _push(`<div class="mt-4 flex flex-wrap gap-2"><button type="button" class="btn btn-primary"${ssrIncludeBooleanAttr(!unref(s).has_unpublished_changes && !!unref(s).published) ? " disabled" : ""}>Publish to website</button>`);
          if (unref(s).published) {
            _push(`<button type="button" class="btn btn-ghost">Withdraw from website</button>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</div>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</section><section id="evidence" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-ev"><div class="flex flex-wrap items-baseline justify-between gap-3"><h2 id="h-ev" class="font-serif text-xl">Evidence</h2>`);
        if (__props.can.evidence) {
          _push(`<button type="button" class="btn btn-ghost"${ssrRenderAttr("aria-expanded", showUpload.value)}>Upload evidence</button>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div>`);
        if (!__props.can.evidence) {
          _push(`<p class="mt-2 text-sm text-ink-muted">Evidence is confidential and visible only to users with the evidence permission.</p>`);
        } else {
          _push(`<!---->`);
        }
        if (showUpload.value && __props.can.evidence) {
          _push(`<div class="mt-4 border border-rule p-4">`);
          _push(ssrRenderComponent(_sfc_main$N, {
            kinds: __props.options.evidenceKinds,
            "standard-id": unref(s).id,
            kind: uploadKind.value,
            supersedes: newVersionOf.value,
            "id-prefix": "sev",
            onDone: ($event) => {
              showUpload.value = false;
              newVersionOf.value = null;
            }
          }, null, _parent));
          _push(`</div>`);
        } else {
          _push(`<!---->`);
        }
        if (__props.evidence?.length) {
          _push(`<ul class="mt-4 divide-y divide-rule text-sm"><!--[-->`);
          ssrRenderList(__props.evidence, (e) => {
            _push(`<li class="${ssrRenderClass([!e.current && "opacity-70", "flex flex-wrap items-start justify-between gap-3 py-3"])}"><div><a${ssrRenderAttr("href", `${unref(p)}/compliance/evidence/${e.id}/download`)} class="link font-medium">${ssrInterpolate(e.title)}</a><span class="ml-1 text-xs">v${ssrInterpolate(e.version)}`);
            if (!e.current) {
              _push(`<!--[--> (superseded)<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            _push(`</span><span class="block text-xs text-ink-muted">${ssrInterpolate(e.kind_label)} · ${ssrInterpolate(fmtSize(e.size))}`);
            if (e.agency) {
              _push(`<!--[--> · ${ssrInterpolate(e.agency)}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            if (e.assessed_on) {
              _push(`<!--[--> · ${ssrInterpolate(unref(date)(e.assessed_on))}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            if (e.officer) {
              _push(`<!--[--> · Officer: ${ssrInterpolate(e.officer)}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            _push(`</span><span class="block text-xs text-ink-muted">Uploaded ${ssrInterpolate(unref(when)(e.uploaded_at))} by ${ssrInterpolate(e.uploaded_by ?? "—")} · scan: ${ssrInterpolate(e.scan)} · SHA-256 ${ssrInterpolate(e.sha256.slice(0, 16))}…</span></div>`);
            if (e.current) {
              _push(`<button type="button" class="link text-xs">Upload new version</button>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</li>`);
          });
          _push(`<!--]--></ul>`);
        } else if (__props.can.evidence) {
          _push(`<p class="mt-3 text-sm text-ink-muted">No evidence uploaded for this standard yet.</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</section><section id="findings" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-fi"><div class="flex flex-wrap items-baseline justify-between gap-3"><h2 id="h-fi" class="font-serif text-xl">Findings &amp; corrective actions</h2>`);
        if (__props.can.records) {
          _push(ssrRenderComponent(unref(Link), {
            href: `${unref(p)}/content/compliance/create`,
            class: "link text-sm"
          }, {
            default: withCtx((_, _push2, _parent2, _scopeId) => {
              if (_push2) {
                _push2(`Record a finding`);
              } else {
                return [
                  createTextVNode("Record a finding")
                ];
              }
            }),
            _: 1
          }, _parent));
        } else {
          _push(`<!---->`);
        }
        _push(`</div>`);
        if (__props.records?.length) {
          _push(`<ul class="mt-3 divide-y divide-rule text-sm"><!--[-->`);
          ssrRenderList(__props.records, (r) => {
            _push(`<li class="flex flex-wrap justify-between gap-2 py-2"><span>`);
            if (__props.can.records) {
              _push(ssrRenderComponent(unref(Link), {
                href: `${unref(p)}/content/compliance/${r.id}`,
                class: "link"
              }, {
                default: withCtx((_, _push2, _parent2, _scopeId) => {
                  if (_push2) {
                    _push2(`${ssrInterpolate(r.title)}`);
                  } else {
                    return [
                      createTextVNode(toDisplayString(r.title), 1)
                    ];
                  }
                }),
                _: 2
              }, _parent));
            } else {
              _push(`<!--[-->${ssrInterpolate(r.title)}<!--]-->`);
            }
            _push(`<span class="block text-xs text-ink-muted">${ssrInterpolate(r.category)}`);
            if (r.responsible_officer) {
              _push(`<!--[--> · ${ssrInterpolate(r.responsible_officer)}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            _push(`</span></span><span class="text-xs">${ssrInterpolate(r.status.replace("_", " "))}`);
            if (r.severity) {
              _push(`<!--[--> · ${ssrInterpolate(r.severity)}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            if (r.due_on) {
              _push(`<!--[--> · due ${ssrInterpolate(unref(date)(r.due_on))}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            _push(`</span></li>`);
          });
          _push(`<!--]--></ul>`);
        } else {
          _push(`<p class="mt-3 text-sm text-ink-muted">No findings are linked to this standard.</p>`);
        }
        _push(`</section><section id="history" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-hi"><h2 id="h-hi" class="font-serif text-xl">Version history and audit trail</h2><div class="mt-3 grid gap-6 lg:grid-cols-2"><div><h3 class="text-sm font-semibold">Versions</h3><ol class="mt-2 divide-y divide-rule text-sm"><!--[-->`);
        ssrRenderList(__props.revisions, (r) => {
          _push(`<li class="py-2"><span class="font-mono text-xs">v${ssrInterpolate(r.version)}</span> ${ssrInterpolate(r.note)} <span class="block text-xs text-ink-muted">${ssrInterpolate(unref(when)(r.at))} · ${ssrInterpolate(r.user ?? "system")} · ${ssrInterpolate(r.status)}</span></li>`);
        });
        _push(`<!--]--></ol></div><div><h3 class="text-sm font-semibold">Audit log</h3><ol class="mt-2 divide-y divide-rule text-sm"><!--[-->`);
        ssrRenderList(__props.history, (a) => {
          _push(`<li class="py-2"><details><summary class="cursor-pointer">${ssrInterpolate(a.event.replace("compliance.", "").replaceAll("_", " "))} <span class="text-xs text-ink-muted">— ${ssrInterpolate(a.user ?? "system")}, ${ssrInterpolate(unref(when)(a.at))}, IP ${ssrInterpolate(a.ip ?? "—")}</span></summary>`);
          if (a.new || a.old) {
            _push(`<table class="mt-2 w-full text-xs"><caption class="sr-only">Changed values</caption><thead><tr><th scope="col" class="p-1 text-left">Field</th><th scope="col" class="p-1 text-left">Before</th><th scope="col" class="p-1 text-left">After</th></tr></thead><tbody><!--[-->`);
            ssrRenderList(Object.keys({ ...a.old ?? {}, ...a.new ?? {} }), (k) => {
              _push(`<tr class="align-top"><th scope="row" class="p-1 text-left font-normal">${ssrInterpolate(k)}</th><td class="break-all p-1 text-ink-muted">${ssrInterpolate(fmtVal(a.old?.[k]))}</td><td class="break-all p-1">${ssrInterpolate(fmtVal(a.new?.[k]))}</td></tr>`);
            });
            _push(`<!--]--></tbody></table>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</details></li>`);
        });
        _push(`<!--]-->`);
        if (!__props.history?.length) {
          _push(`<li class="py-2 text-ink-muted">No changes recorded yet.</li>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</ol></div></div></section><!--]-->`);
      } else {
        _push(`<!---->`);
      }
      _push(`<!--]-->`);
    };
  }
});
const _sfc_setup$M = _sfc_main$M.setup;
_sfc_main$M.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Compliance/Edit.vue");
  return _sfc_setup$M ? _sfc_setup$M(props, ctx) : void 0;
};
const __vite_glob_0_7 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$M
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$L = /* @__PURE__ */ defineComponent({
  __name: "Pagination",
  __ssrInlineRender: true,
  props: {
    links: {}
  },
  setup(__props) {
    const clean = (l) => l.replace("&laquo;", "«").replace("&raquo;", "»");
    return (_ctx, _push, _parent, _attrs) => {
      if (__props.links.length > 3) {
        _push(`<nav${ssrRenderAttrs(mergeProps({
          "aria-label": "Pagination",
          class: "mt-10"
        }, _attrs))}><ul class="flex flex-wrap gap-1"><!--[-->`);
        ssrRenderList(__props.links, (l, i) => {
          _push(`<li>`);
          if (l.url) {
            _push(ssrRenderComponent(unref(Link), {
              href: l.url,
              "preserve-scroll": "",
              class: ["block min-w-10 border px-3 py-2 text-center text-sm", l.active ? "border-ink bg-ink text-white" : "border-rule bg-white text-ink hover:border-ink"],
              "aria-current": l.active ? "page" : void 0
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`${ssrInterpolate(clean(l.label))}`);
                } else {
                  return [
                    createTextVNode(toDisplayString(clean(l.label)), 1)
                  ];
                }
              }),
              _: 2
            }, _parent));
          } else {
            _push(`<span class="block min-w-10 border border-rule px-3 py-2 text-center text-sm text-ink-muted">${ssrInterpolate(clean(l.label))}</span>`);
          }
          _push(`</li>`);
        });
        _push(`<!--]--></ul></nav>`);
      } else {
        _push(`<!---->`);
      }
    };
  }
});
const _sfc_setup$L = _sfc_main$L.setup;
_sfc_main$L.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/Pagination.vue");
  return _sfc_setup$L ? _sfc_setup$L(props, ctx) : void 0;
};
const _sfc_main$K = /* @__PURE__ */ defineComponent({
  __name: "Evidence",
  __ssrInlineRender: true,
  props: {
    evidence: {},
    filters: {},
    kinds: {},
    standards: {},
    records: {},
    accept: {}
  },
  setup(__props) {
    const props = __props;
    const p = usePage().props.admin.prefix;
    const f = reactive({ kind: props.filters.kind ?? "", standard: props.filters.standard ?? "", q: props.filters.q ?? "", all_versions: !!props.filters.all_versions });
    const newVersionOf = ref(null);
    const fmtSize = (n) => n > 1048576 ? (n / 1048576).toFixed(1) + " MB" : Math.ceil(n / 1024) + " KB";
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Compliance evidence · HRI Admin" }, null, _parent));
      _push(`<p class="text-sm">`);
      _push(ssrRenderComponent(unref(Link), {
        href: `${unref(p)}/compliance`,
        class: "link"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`← Compliance &amp; certifications`);
          } else {
            return [
              createTextVNode("← Compliance & certifications")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</p><h1 class="mt-2 font-serif text-3xl">Evidence library</h1><p class="mt-2 max-w-3xl text-sm text-ink-muted">Assessment, audit, VAPT and penetration-test reports, certificates, checklists and corrective-action records. Files are confidential: they are stored outside the website, never shown publicly (except a certificate an administrator explicitly publishes), and every download is logged.</p><section class="card mt-6 p-5" aria-labelledby="up"><h2 id="up" class="font-serif text-xl">${ssrInterpolate(newVersionOf.value ? "Upload a new version" : "Upload evidence")}</h2><div class="mt-3">`);
      _push(ssrRenderComponent(_sfc_main$N, {
        kinds: __props.kinds,
        standards: __props.standards,
        records: __props.records,
        supersedes: newVersionOf.value,
        accept: __props.accept,
        onDone: ($event) => newVersionOf.value = null
      }, null, _parent));
      _push(`</div>`);
      if (newVersionOf.value) {
        _push(`<button type="button" class="link mt-2 text-sm">Cancel new version</button>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</section><form class="mt-8 flex flex-wrap items-end gap-3" role="search"><div><label for="q" class="field-label">Search title</label><input id="q"${ssrRenderAttr("value", f.q)} type="search" class="field"></div><div><label for="k" class="field-label">Type</label><select id="k" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(f.kind) ? ssrLooseContain(f.kind, "") : ssrLooseEqual(f.kind, "")) ? " selected" : ""}>All</option><!--[-->`);
      ssrRenderList(__props.kinds, (l, k) => {
        _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(f.kind) ? ssrLooseContain(f.kind, k) : ssrLooseEqual(f.kind, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
      });
      _push(`<!--]--></select></div><div><label for="s" class="field-label">Standard</label><select id="s" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(f.standard) ? ssrLooseContain(f.standard, "") : ssrLooseEqual(f.standard, "")) ? " selected" : ""}>All</option><!--[-->`);
      ssrRenderList(__props.standards, (l, k) => {
        _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(f.standard) ? ssrLooseContain(f.standard, k) : ssrLooseEqual(f.standard, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
      });
      _push(`<!--]--></select></div><label class="inline-flex items-center gap-2 pb-2 text-sm"><input${ssrIncludeBooleanAttr(Array.isArray(f.all_versions) ? ssrLooseContain(f.all_versions, null) : f.all_versions) ? " checked" : ""} type="checkbox"> Include superseded versions</label><button class="btn btn-ghost">Filter</button></form><div class="mt-3 overflow-x-auto border border-rule bg-white"><table class="w-full text-left text-sm"><caption class="sr-only">Evidence files</caption><thead class="bg-paper text-xs uppercase tracking-wider text-ink-muted"><tr><th scope="col" class="p-3">Document</th><th scope="col" class="p-3">Type</th><th scope="col" class="p-3">Standard</th><th scope="col" class="p-3">Date / agency / officer</th><th scope="col" class="p-3">Uploaded</th><th scope="col" class="p-3"><span class="sr-only">Actions</span></th></tr></thead><tbody class="divide-y divide-rule align-top"><!--[-->`);
      ssrRenderList(__props.evidence.data, (e) => {
        _push(`<tr class="${ssrRenderClass(!e.current && "opacity-70")}"><th scope="row" class="p-3 font-normal"><a${ssrRenderAttr("href", `${unref(p)}/compliance/evidence/${e.id}/download`)} class="link font-medium">${ssrInterpolate(e.title)}</a><span class="block text-xs text-ink-muted">v${ssrInterpolate(e.version)}${ssrInterpolate(e.current ? "" : " (superseded)")} · ${ssrInterpolate(fmtSize(e.size))} · scan: ${ssrInterpolate(e.scan)}</span></th><td class="p-3">${ssrInterpolate(e.kind_label)}</td><td class="p-3">${ssrInterpolate(e.standard ?? "—")}</td><td class="p-3 text-xs">${ssrInterpolate(unref(date)(e.assessed_on))}<br>${ssrInterpolate(e.agency ?? "")}<br>${ssrInterpolate(e.officer ?? "")}</td><td class="p-3 text-xs">${ssrInterpolate(unref(when)(e.uploaded_at))}<br>${ssrInterpolate(e.uploaded_by)}</td><td class="p-3 text-xs">`);
        if (e.current) {
          _push(`<button type="button" class="link">New version</button>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td></tr>`);
      });
      _push(`<!--]-->`);
      if (!__props.evidence.data.length) {
        _push(`<tr><td colspan="6" class="p-4 text-ink-muted">No evidence matches.</td></tr>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</tbody></table></div>`);
      _push(ssrRenderComponent(_sfc_main$L, {
        links: __props.evidence.links,
        class: "mt-4"
      }, null, _parent));
      _push(`<!--]-->`);
    };
  }
});
const _sfc_setup$K = _sfc_main$K.setup;
_sfc_main$K.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Compliance/Evidence.vue");
  return _sfc_setup$K ? _sfc_setup$K(props, ctx) : void 0;
};
const __vite_glob_0_8 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$K
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$J = /* @__PURE__ */ defineComponent({
  __name: "Index",
  __ssrInlineRender: true,
  props: {
    stats: {},
    standards: {},
    checks: {},
    options: {},
    can: {}
  },
  setup(__props) {
    const props = __props;
    const p = usePage().props.admin.prefix;
    const category = ref("");
    const status = ref("");
    const order = ref([...props.standards]);
    const reordered = ref(false);
    const rows = computed(() => order.value.filter((s) => (!category.value || s.category === category.value) && (!status.value || s.compliance_status === status.value || s.certification_status === status.value)));
    const announce = ref("");
    const tiles = computed(() => [
      { label: "Applicable standards", n: props.stats.applicable },
      { label: "Compliant (internally verified)", n: props.stats.compliant, good: true },
      { label: "Formal certifications / assessments", n: props.stats.certified, good: true },
      { label: "Assessments in progress", n: props.stats.in_assessment },
      { label: "Not yet verified", n: props.stats.not_verified },
      { label: "Open mandatory requirements", n: props.stats.pending_requirements, bad: props.stats.pending_requirements > 0 },
      { label: "Expired certificates", n: props.stats.expired, bad: props.stats.expired > 0 },
      { label: "Expiring within 90 days", n: props.stats.expiring, bad: props.stats.expiring > 0 },
      { label: "Open findings & corrective actions", n: props.stats.open_actions, bad: props.stats.overdue_actions > 0, note: props.stats.overdue_actions ? `${props.stats.overdue_actions} overdue` : "" },
      { label: "Unpublished changes", n: props.stats.unpublished }
    ]);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Compliance & certifications · HRI Admin" }, null, _parent));
      _push(`<div class="flex flex-wrap items-end justify-between gap-4"><div><h1 class="font-serif text-3xl">Website compliance &amp; certifications</h1><p class="mt-2 max-w-3xl text-sm text-ink-muted"> The standards register drives the “Standards &amp; Compliance” footer and the public <a href="/website-compliance/" target="_blank" class="link">website compliance page</a>. “Compliant with” means HRI has implemented and internally verified a standard. “Certified” is recorded only with a certificate issued by the authorised body. </p></div><div class="flex flex-wrap gap-2">`);
      if (__props.can.evidence) {
        _push(ssrRenderComponent(unref(Link), {
          href: `${unref(p)}/compliance/evidence`,
          class: "btn btn-ghost"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`Evidence library`);
            } else {
              return [
                createTextVNode("Evidence library")
              ];
            }
          }),
          _: 1
        }, _parent));
      } else {
        _push(`<!---->`);
      }
      if (__props.can.records) {
        _push(ssrRenderComponent(unref(Link), {
          href: `${unref(p)}/content/compliance`,
          class: "btn btn-ghost"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`Findings &amp; actions`);
            } else {
              return [
                createTextVNode("Findings & actions")
              ];
            }
          }),
          _: 1
        }, _parent));
      } else {
        _push(`<!---->`);
      }
      if (__props.can.manage) {
        _push(ssrRenderComponent(unref(Link), {
          href: `${unref(p)}/compliance/standards/create`,
          class: "btn btn-primary"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`Add standard`);
            } else {
              return [
                createTextVNode("Add standard")
              ];
            }
          }),
          _: 1
        }, _parent));
      } else {
        _push(`<!---->`);
      }
      _push(`</div></div><dl class="mt-6 grid grid-cols-2 gap-px border border-rule bg-rule sm:grid-cols-3 lg:grid-cols-5"><!--[-->`);
      ssrRenderList(tiles.value, (t) => {
        _push(`<div class="bg-white p-4"><dt class="text-xs uppercase tracking-wider text-ink-muted">${ssrInterpolate(t.label)}</dt><dd class="${ssrRenderClass([t.bad ? "text-alert" : t.good && t.n ? "text-success" : "", "font-serif text-3xl"])}">${ssrInterpolate(t.n)}`);
        if (t.note) {
          _push(`<span class="ml-2 font-sans text-xs text-alert">${ssrInterpolate(t.note)}</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</dd></div>`);
      });
      _push(`<!--]--></dl><section class="card mt-8 p-5" aria-labelledby="auto"><div class="flex flex-wrap items-baseline justify-between gap-3"><h2 id="auto" class="font-serif text-xl">Automated checks</h2><div class="flex gap-3 text-sm">`);
      _push(ssrRenderComponent(unref(Link), {
        href: `${unref(p)}/compliance/checks`,
        class: "link"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Details and history`);
          } else {
            return [
              createTextVNode("Details and history")
            ];
          }
        }),
        _: 1
      }, _parent));
      if (__props.can.manage) {
        _push(`<button type="button" class="link">Run now</button>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div></div><p class="mt-1 text-sm text-ink-muted"><strong>Monitoring indicators only.</strong> Automated results are not a formal or independent assessment and never change a standard&#39;s status.</p><ul class="mt-3 grid gap-2 text-sm sm:grid-cols-2 lg:grid-cols-3"><!--[-->`);
      ssrRenderList(__props.checks, (c) => {
        _push(`<li class="flex items-start gap-2"><span class="${ssrRenderClass([[unref(tag), unref(tone)[c.status ?? "skip"]], "w-12 shrink-0 text-center uppercase"])}">${ssrInterpolate(c.status ?? "n/a")}</span><span><span class="font-medium">${ssrInterpolate(c.label)}</span><br><span class="text-ink-muted">${ssrInterpolate(c.summary ?? "Not run yet.")}</span></span></li>`);
      });
      _push(`<!--]--></ul></section><section class="mt-8" aria-labelledby="reg"><div class="flex flex-wrap items-end justify-between gap-3"><h2 id="reg" class="font-serif text-2xl">Standards register</h2><div class="flex flex-wrap items-end gap-2"><div><label for="fc" class="field-label">Category</label><select id="fc" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(category.value) ? ssrLooseContain(category.value, "") : ssrLooseEqual(category.value, "")) ? " selected" : ""}>All</option><!--[-->`);
      ssrRenderList(__props.options.categories, (l, k) => {
        _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(category.value) ? ssrLooseContain(category.value, k) : ssrLooseEqual(category.value, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
      });
      _push(`<!--]--></select></div><div><label for="fs" class="field-label">Status</label><select id="fs" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(status.value) ? ssrLooseContain(status.value, "") : ssrLooseEqual(status.value, "")) ? " selected" : ""}>All</option><!--[-->`);
      ssrRenderList(__props.options.compliance, (l, k) => {
        _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(status.value) ? ssrLooseContain(status.value, k) : ssrLooseEqual(status.value, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
      });
      _push(`<!--]--><!--[-->`);
      ssrRenderList(__props.options.certification, (l, k) => {
        _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(status.value) ? ssrLooseContain(status.value, k) : ssrLooseEqual(status.value, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
      });
      _push(`<!--]--></select></div>`);
      if (reordered.value && __props.can.display) {
        _push(`<button type="button" class="btn btn-primary">Save order</button>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div></div><p class="sr-only" aria-live="polite">${ssrInterpolate(announce.value)}</p><div class="mt-3 overflow-x-auto border border-rule bg-white"><table class="w-full text-left text-sm"><caption class="sr-only">Standards register, in public display order</caption><thead class="bg-paper text-xs uppercase tracking-wider text-ink-muted"><tr><th scope="col" class="p-3">Standard</th><th scope="col" class="p-3">Applicability</th><th scope="col" class="p-3">Compliance</th><th scope="col" class="p-3">Certification</th><th scope="col" class="p-3">Requirements</th><th scope="col" class="p-3">Public</th>`);
      if (__props.can.display) {
        _push(`<th scope="col" class="p-3"><span class="sr-only">Order</span></th>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(rows.value, (s) => {
        _push(`<tr><th scope="row" class="p-3 font-normal">`);
        _push(ssrRenderComponent(unref(Link), {
          href: `${unref(p)}/compliance/standards/${s.id}`,
          class: "link font-medium"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(s.short_name)}`);
            } else {
              return [
                createTextVNode(toDisplayString(s.short_name), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`<span class="block text-xs text-ink-muted">${ssrInterpolate(__props.options.categories[s.category])}`);
        if (s.version) {
          _push(`<!--[--> · ${ssrInterpolate(s.version)}<!--]-->`);
        } else {
          _push(`<!---->`);
        }
        _push(`</span></th><td class="p-3">${ssrInterpolate(__props.options.applicability[s.applicability])}</td><td class="p-3"><span class="${ssrRenderClass([unref(tag), unref(tone)[s.compliance_status]])}">${ssrInterpolate(__props.options.compliance[s.compliance_status])}</span>`);
        if (s.last_verified_on) {
          _push(`<span class="block text-xs text-ink-muted">Verified ${ssrInterpolate(unref(date)(s.last_verified_on))}</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td><td class="p-3"><span class="${ssrRenderClass([unref(tag), unref(tone)[s.expired ? "expired" : s.certification_status]])}">${ssrInterpolate(s.expired ? "Expired" : __props.options.certification[s.certification_status])}</span>`);
        if (s.expires_on) {
          _push(`<span class="block text-xs text-ink-muted">Valid to ${ssrInterpolate(unref(date)(s.expires_on))}</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td><td class="p-3">${ssrInterpolate(s.done)} / ${ssrInterpolate(s.requirements)} met `);
        if (s.open) {
          _push(`<span class="block text-xs text-alert">${ssrInterpolate(s.open)} mandatory open</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td><td class="p-3 text-xs">`);
        if (s.show_in_footer) {
          _push(`<span>Footer · </span>`);
        } else {
          _push(`<!---->`);
        }
        if (s.show_on_page) {
          _push(`<span>Page</span>`);
        } else {
          _push(`<!---->`);
        }
        if (!s.show_in_footer && !s.show_on_page) {
          _push(`<span>Hidden</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`<span class="${ssrRenderClass([s.unpublished ? "font-medium text-[#6b4e00]" : "text-ink-muted", "block"])}">${ssrInterpolate(!s.published ? "Not published" : s.unpublished ? "Unpublished changes" : "Published")} (${ssrInterpolate(s.mode)})</span></td>`);
        if (__props.can.display) {
          _push(`<td class="whitespace-nowrap p-3">`);
          if (!category.value && !status.value) {
            _push(`<!--[--><button type="button" class="btn btn-ghost !px-2 !py-1"${ssrRenderAttr("aria-label", `Move ${s.short_name} up`)}>↑</button><button type="button" class="btn btn-ghost ml-1 !px-2 !py-1"${ssrRenderAttr("aria-label", `Move ${s.short_name} down`)}>↓</button><!--]-->`);
          } else {
            _push(`<!---->`);
          }
          _push(`</td>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</tr>`);
      });
      _push(`<!--]-->`);
      if (!rows.value.length) {
        _push(`<tr><td colspan="7" class="p-4 text-ink-muted">No standards match.</td></tr>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</tbody></table></div><p class="mt-2 text-xs text-ink-muted">Last automated run: ${ssrInterpolate(unref(when)(__props.checks.find((c) => c.at)?.at))}</p></section><!--]-->`);
    };
  }
});
const _sfc_setup$J = _sfc_main$J.setup;
_sfc_main$J.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Compliance/Index.vue");
  return _sfc_setup$J ? _sfc_setup$J(props, ctx) : void 0;
};
const __vite_glob_0_9 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$J
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$I = /* @__PURE__ */ defineComponent({
  __name: "Dashboard",
  __ssrInlineRender: true,
  props: {
    counts: {},
    pending: {},
    mine: {},
    security: {}
  },
  setup(__props) {
    const p = usePage().props.admin.prefix;
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Dashboard · HRI Admin" }, null, _parent));
      _push(`<h1 class="font-serif text-3xl">Dashboard</h1><dl class="mt-6 grid grid-cols-2 gap-px border border-rule bg-rule md:grid-cols-6"><!--[-->`);
      ssrRenderList(__props.counts, (n, k) => {
        _push(`<div class="bg-white p-4"><dt class="text-xs uppercase tracking-wider text-ink-muted">${ssrInterpolate(k)}</dt><dd class="font-serif text-3xl">${ssrInterpolate(n)}</dd></div>`);
      });
      _push(`<!--]--></dl><div class="mt-8 grid gap-8 lg:grid-cols-2"><section class="card p-5" aria-labelledby="q"><h2 id="q" class="font-serif text-xl">Awaiting review or publication</h2><ul class="mt-3 divide-y divide-rule text-sm"><!--[-->`);
      ssrRenderList(__props.pending, (i) => {
        _push(`<li class="flex justify-between gap-4 py-2">`);
        _push(ssrRenderComponent(unref(Link), {
          href: `${unref(p)}/content/${i.resource}/${i.id}`,
          class: "link"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(i.title)}`);
            } else {
              return [
                createTextVNode(toDisplayString(i.title), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`<span class="shrink-0 text-ink-muted">${ssrInterpolate(i.status)} · ${ssrInterpolate(i.updated)}</span></li>`);
      });
      _push(`<!--]-->`);
      if (!__props.pending.length) {
        _push(`<li class="py-2 text-ink-muted">Nothing is waiting.</li>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</ul></section><section class="card p-5" aria-labelledby="m"><h2 id="m" class="font-serif text-xl">My drafts</h2><ul class="mt-3 divide-y divide-rule text-sm"><!--[-->`);
      ssrRenderList(__props.mine, (d) => {
        _push(`<li class="py-2">`);
        _push(ssrRenderComponent(unref(Link), {
          href: `${unref(p)}/content/pages/${d.id}`,
          class: "link"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(d.title)}`);
            } else {
              return [
                createTextVNode(toDisplayString(d.title), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(` <span class="text-ink-muted">${ssrInterpolate(d.path)}</span></li>`);
      });
      _push(`<!--]-->`);
      if (!__props.mine.length) {
        _push(`<li class="py-2 text-ink-muted">No drafts.</li>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</ul></section>`);
      if (__props.security) {
        _push(`<section class="card p-5 lg:col-span-2" aria-labelledby="s"><h2 id="s" class="font-serif text-xl">Security, last 24 hours</h2><dl class="mt-3 grid grid-cols-2 gap-4 text-sm md:grid-cols-5"><div><dt class="text-ink-muted">Failed sign-ins</dt><dd class="${ssrRenderClass([__props.security.failed24h > 20 && "text-alert", "font-serif text-2xl"])}">${ssrInterpolate(__props.security.failed24h)}</dd></div><div><dt class="text-ink-muted">Blocked by IP binding</dt><dd class="font-serif text-2xl">${ssrInterpolate(__props.security.denied24h)}</dd></div><div><dt class="text-ink-muted">Locked accounts</dt><dd class="${ssrRenderClass([{ "text-alert": __props.security.locked > 0 }, "font-serif text-2xl"])}">${ssrInterpolate(__props.security.locked)}</dd></div><div><dt class="text-ink-muted">Unscanned uploads</dt><dd class="${ssrRenderClass([{ "text-alert": __props.security.unscanned > 0 }, "font-serif text-2xl"])}">${ssrInterpolate(__props.security.unscanned)}</dd></div><div><dt class="text-ink-muted">Open compliance items</dt><dd class="font-serif text-2xl">${ssrInterpolate(__props.security.openFindings)}</dd></div></dl>`);
        _push(ssrRenderComponent(unref(Link), {
          href: `${unref(p)}/security`,
          class: "link mt-4 inline-block text-sm"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`Open the security centre`);
            } else {
              return [
                createTextVNode("Open the security centre")
              ];
            }
          }),
          _: 1
        }, _parent));
        _push(`</section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><!--]-->`);
    };
  }
});
const _sfc_setup$I = _sfc_main$I.setup;
_sfc_main$I.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Dashboard.vue");
  return _sfc_setup$I ? _sfc_setup$I(props, ctx) : void 0;
};
const __vite_glob_0_10 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$I
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$H = /* @__PURE__ */ defineComponent({
  __name: "Documents",
  __ssrInlineRender: true,
  props: {
    documents: {},
    q: {},
    maxKb: {},
    accept: {}
  },
  setup(__props) {
    usePage().props.admin.prefix;
    const form = useForm({ title: "", category: "", file: null, is_public: true });
    const scanClass = { clean: "text-success", infected: "text-alert", skipped: "text-gold", pending: "text-gold" };
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Documents · HRI Admin" }, null, _parent));
      _push(`<h1 class="font-serif text-3xl">Documents &amp; downloads</h1><form class="card mt-6 grid gap-4 p-5 md:grid-cols-4"><div class="md:col-span-2"><label for="dt" class="field-label">Title</label><input id="dt"${ssrRenderAttr("value", unref(form).title)} class="field" required>`);
      if (unref(form).errors.title) {
        _push(`<p class="field-error">${ssrInterpolate(unref(form).errors.title)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div><label for="dc" class="field-label">Category</label><input id="dc"${ssrRenderAttr("value", unref(form).category)} class="field" placeholder="e.g. circulars, holidays"></div><div class="flex items-end"><label class="flex items-center gap-2 text-sm"><input${ssrIncludeBooleanAttr(Array.isArray(unref(form).is_public) ? ssrLooseContain(unref(form).is_public, null) : unref(form).is_public) ? " checked" : ""} type="checkbox" class="accent-ink"> Publicly downloadable</label></div><div class="md:col-span-3"><label for="df" class="field-label">File (max ${ssrInterpolate(Math.round(__props.maxKb / 1024))} MB)</label><input id="df" type="file"${ssrRenderAttr("accept", __props.accept)} class="field" required>`);
      if (unref(form).errors.file) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.file)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<p class="mt-1 text-xs text-ink-muted">Files are checked for type and scanned for malware. For accessibility, upload tagged PDFs with selectable text.</p></div><div class="flex items-end"><button class="btn btn-primary"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""}>Upload</button></div>`);
      if (unref(form).progress) {
        _push(`<progress${ssrRenderAttr("value", unref(form).progress.percentage)} max="100" class="md:col-span-4 w-full"></progress>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</form><div class="mt-6 overflow-x-auto border border-rule bg-white"><table class="w-full text-left text-sm"><thead class="bg-paper-deep"><tr><th scope="col" class="p-3">Title</th><th scope="col" class="p-3">Category</th><th scope="col" class="p-3">Size</th><th scope="col" class="p-3">Scan</th><th scope="col" class="p-3">Uploaded</th><th scope="col" class="p-3"><span class="sr-only">Actions</span></th></tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.documents.data, (d) => {
        _push(`<tr><td class="p-3"><a${ssrRenderAttr("href", d.url)} class="link" target="_blank">${ssrInterpolate(d.title)}</a>`);
        if (!d.public) {
          _push(`<span class="ml-2 text-xs text-ink-muted">(private)</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td><td class="p-3">${ssrInterpolate(d.category)}</td><td class="p-3">${ssrInterpolate(unref(fileSize)(d.size))}</td><td class="${ssrRenderClass([scanClass[d.scan], "p-3 font-medium"])}">${ssrInterpolate(d.scan)}</td><td class="p-3">${ssrInterpolate(d.at)}</td><td class="p-3 text-right"><button type="button" class="text-alert underline">Delete</button></td></tr>`);
      });
      _push(`<!--]--></tbody></table></div>`);
      _push(ssrRenderComponent(_sfc_main$L, {
        links: __props.documents.links
      }, null, _parent));
      _push(`<!--]-->`);
    };
  }
});
const _sfc_setup$H = _sfc_main$H.setup;
_sfc_main$H.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Documents.vue");
  return _sfc_setup$H ? _sfc_setup$H(props, ctx) : void 0;
};
const __vite_glob_0_11 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$H
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$G = /* @__PURE__ */ defineComponent({
  __name: "Index",
  __ssrInlineRender: true,
  props: {
    media: {},
    filters: {},
    categories: {},
    tags: {},
    stats: {},
    limits: {},
    can: {}
  },
  setup(__props) {
    const props = __props;
    const base = `${usePage().props.admin.prefix}/media`;
    const f = ref({ q: "", category: "", tag: "", usage: "", alt: "", visibility: "", sort: "newest", ...props.filters });
    let t;
    watch(f, () => {
      clearTimeout(t);
      t = window.setTimeout(() => router.get(base, Object.fromEntries(Object.entries(f.value).filter(([, v]) => v)), { preserveState: true, preserveScroll: true, replace: true }), 300);
    }, { deep: true });
    const up = useForm({ files: [], category_id: "", tags: "", is_private: false });
    const dragging = ref(false);
    const uploadErrors = computed(() => Object.entries(up.errors).map(([, v]) => v));
    const selected = ref(/* @__PURE__ */ new Set());
    const allOnPage = computed(() => props.media.data.length > 0 && props.media.data.every((m) => selected.value.has(m.id)));
    const bulk = ref({ action: "category", category_id: "", tag: "" });
    const newCat = useForm({ name: "" });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Media library · HRI Admin" }, null, _parent));
      _push(`<div class="flex flex-wrap items-end justify-between gap-4"><div><h1 class="font-serif text-3xl">Media library</h1><p class="mt-1 text-sm text-ink-muted">${ssrInterpolate(__props.stats.total)} images · ${ssrInterpolate(unref(fileSize)(__props.stats.bytes))} uploaded · <button type="button" class="link">${ssrInterpolate(__props.stats.needsAlt)} need alternative text</button> · <button type="button" class="link">${ssrInterpolate(__props.stats.unused)} unused</button></p></div></div><form class="card mt-6 p-5" aria-labelledby="up-h"><h2 id="up-h" class="font-serif text-xl">Upload images</h2><label class="${ssrRenderClass([dragging.value ? "border-ink bg-paper-deep" : "border-rule bg-paper", "mt-3 flex cursor-pointer flex-col items-center justify-center border-2 border-dashed p-6 text-center"])}"><span class="font-medium">Drop images here or <span class="link">choose files</span> (up to 50 at once)</span><span class="mt-1 text-xs text-ink-muted">JPEG, PNG, WebP or GIF, max ${ssrInterpolate(Math.round(__props.limits.maxKb / 1024))} MB each. Files are checked, scanned, stripped of location data and optimised automatically.</span><input type="file" multiple accept=".jpg,.jpeg,.png,.webp,.gif" class="sr-only"></label>`);
      if (unref(up).files.length) {
        _push(`<ul class="mt-3 flex flex-wrap gap-2 text-xs"><!--[-->`);
        ssrRenderList(unref(up).files, (file, i) => {
          _push(`<li class="flex items-center gap-1 border border-rule bg-white px-2 py-1">${ssrInterpolate(file.name)} <span class="text-ink-muted">${ssrInterpolate(unref(fileSize)(file.size))}</span><button type="button" class="text-alert"${ssrRenderAttr("aria-label", `Remove ${file.name}`)}>×</button></li>`);
        });
        _push(`<!--]--></ul>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="mt-4 grid gap-3 md:grid-cols-4"><div><label for="u-cat" class="field-label">Category</label><select id="u-cat" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(unref(up).category_id) ? ssrLooseContain(unref(up).category_id, "") : ssrLooseEqual(unref(up).category_id, "")) ? " selected" : ""}>—</option><!--[-->`);
      ssrRenderList(__props.categories, (c) => {
        _push(`<option${ssrRenderAttr("value", String(c.id))}${ssrIncludeBooleanAttr(Array.isArray(unref(up).category_id) ? ssrLooseContain(unref(up).category_id, String(c.id)) : ssrLooseEqual(unref(up).category_id, String(c.id))) ? " selected" : ""}>${ssrInterpolate(c.name)}</option>`);
      });
      _push(`<!--]--></select></div><div><label for="u-tags" class="field-label">Tags (comma separated)</label><input id="u-tags"${ssrRenderAttr("value", unref(up).tags)} class="field" placeholder="e.g. foundation-day, 2026"></div><label class="flex items-end gap-2 pb-2 text-sm"><input${ssrIncludeBooleanAttr(Array.isArray(unref(up).is_private) ? ssrLooseContain(unref(up).is_private, null) : unref(up).is_private) ? " checked" : ""} type="checkbox" class="accent-ink"> Private (admin portal only)</label><div class="flex items-end"><button class="btn btn-primary w-full"${ssrIncludeBooleanAttr(!unref(up).files.length || unref(up).processing) ? " disabled" : ""}>${ssrInterpolate(unref(up).processing ? "Uploading…" : `Upload ${unref(up).files.length || ""}`)}</button></div></div>`);
      if (unref(up).progress) {
        _push(`<progress${ssrRenderAttr("value", unref(up).progress.percentage)} max="100" class="mt-3 w-full"></progress>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<!--[-->`);
      ssrRenderList(uploadErrors.value, (e, i) => {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(e)}</p>`);
      });
      _push(`<!--]--><p class="mt-2 text-xs text-ink-muted">After uploading, open each image to add alternative text. Images without it are flagged and cannot be placed on public pages. Identical files are detected and reused.</p></form><div class="mt-6 grid gap-6 xl:grid-cols-[1fr_16rem]"><section aria-labelledby="lib-h"><h2 id="lib-h" class="sr-only">Images</h2><div class="grid gap-3 md:grid-cols-3 lg:grid-cols-7"><div class="lg:col-span-2"><label for="f-q" class="field-label">Search</label><input id="f-q"${ssrRenderAttr("value", f.value.q)} type="search" class="field" placeholder="Title, alt text, file name, tag, person or page…"></div><div><label for="f-c" class="field-label">Category</label><select id="f-c" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(f.value.category) ? ssrLooseContain(f.value.category, "") : ssrLooseEqual(f.value.category, "")) ? " selected" : ""}>All</option><option value="none"${ssrIncludeBooleanAttr(Array.isArray(f.value.category) ? ssrLooseContain(f.value.category, "none") : ssrLooseEqual(f.value.category, "none")) ? " selected" : ""}>Uncategorised</option><!--[-->`);
      ssrRenderList(__props.categories, (c) => {
        _push(`<option${ssrRenderAttr("value", String(c.id))}${ssrIncludeBooleanAttr(Array.isArray(f.value.category) ? ssrLooseContain(f.value.category, String(c.id)) : ssrLooseEqual(f.value.category, String(c.id))) ? " selected" : ""}>${ssrInterpolate(c.name)}</option>`);
      });
      _push(`<!--]--></select></div><div><label for="f-t" class="field-label">Tag</label><select id="f-t" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(f.value.tag) ? ssrLooseContain(f.value.tag, "") : ssrLooseEqual(f.value.tag, "")) ? " selected" : ""}>All</option><!--[-->`);
      ssrRenderList(__props.tags, (tg) => {
        _push(`<option${ssrRenderAttr("value", tg)}${ssrIncludeBooleanAttr(Array.isArray(f.value.tag) ? ssrLooseContain(f.value.tag, tg) : ssrLooseEqual(f.value.tag, tg)) ? " selected" : ""}>${ssrInterpolate(tg)}</option>`);
      });
      _push(`<!--]--></select></div><div><label for="f-u" class="field-label">Usage</label><select id="f-u" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(f.value.usage) ? ssrLooseContain(f.value.usage, "") : ssrLooseEqual(f.value.usage, "")) ? " selected" : ""}>Any</option><option value="used"${ssrIncludeBooleanAttr(Array.isArray(f.value.usage) ? ssrLooseContain(f.value.usage, "used") : ssrLooseEqual(f.value.usage, "used")) ? " selected" : ""}>In use</option><option value="unused"${ssrIncludeBooleanAttr(Array.isArray(f.value.usage) ? ssrLooseContain(f.value.usage, "unused") : ssrLooseEqual(f.value.usage, "unused")) ? " selected" : ""}>Not used</option></select></div><div><label for="f-a" class="field-label">Accessibility</label><select id="f-a" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(f.value.alt) ? ssrLooseContain(f.value.alt, "") : ssrLooseEqual(f.value.alt, "")) ? " selected" : ""}>Any</option><option value="missing"${ssrIncludeBooleanAttr(Array.isArray(f.value.alt) ? ssrLooseContain(f.value.alt, "missing") : ssrLooseEqual(f.value.alt, "missing")) ? " selected" : ""}>Missing alt text</option></select></div><div><label for="f-s" class="field-label">Sort</label><select id="f-s" class="field"><option value="newest"${ssrIncludeBooleanAttr(Array.isArray(f.value.sort) ? ssrLooseContain(f.value.sort, "newest") : ssrLooseEqual(f.value.sort, "newest")) ? " selected" : ""}>Newest</option><option value="oldest"${ssrIncludeBooleanAttr(Array.isArray(f.value.sort) ? ssrLooseContain(f.value.sort, "oldest") : ssrLooseEqual(f.value.sort, "oldest")) ? " selected" : ""}>Oldest</option><option value="title"${ssrIncludeBooleanAttr(Array.isArray(f.value.sort) ? ssrLooseContain(f.value.sort, "title") : ssrLooseEqual(f.value.sort, "title")) ? " selected" : ""}>Title</option><option value="largest"${ssrIncludeBooleanAttr(Array.isArray(f.value.sort) ? ssrLooseContain(f.value.sort, "largest") : ssrLooseEqual(f.value.sort, "largest")) ? " selected" : ""}>Largest file</option><option value="most-used"${ssrIncludeBooleanAttr(Array.isArray(f.value.sort) ? ssrLooseContain(f.value.sort, "most-used") : ssrLooseEqual(f.value.sort, "most-used")) ? " selected" : ""}>Most used</option></select></div></div><div class="mt-4 flex flex-wrap items-center gap-3 border border-rule bg-paper-deep px-3 py-2 text-sm"><label class="flex items-center gap-2"><input type="checkbox" class="accent-ink"${ssrIncludeBooleanAttr(allOnPage.value) ? " checked" : ""}> Select page</label><span>${ssrInterpolate(selected.value.size)} selected · ${ssrInterpolate(__props.media.total)} found</span>`);
      if (selected.value.size) {
        _push(`<!--[--><label for="b-a" class="sr-only">Bulk action</label><select id="b-a" class="field w-auto py-1"><option value="category"${ssrIncludeBooleanAttr(Array.isArray(bulk.value.action) ? ssrLooseContain(bulk.value.action, "category") : ssrLooseEqual(bulk.value.action, "category")) ? " selected" : ""}>Set category</option><option value="tag"${ssrIncludeBooleanAttr(Array.isArray(bulk.value.action) ? ssrLooseContain(bulk.value.action, "tag") : ssrLooseEqual(bulk.value.action, "tag")) ? " selected" : ""}>Add tag</option>`);
        if (__props.can.delete) {
          _push(`<option value="delete"${ssrIncludeBooleanAttr(Array.isArray(bulk.value.action) ? ssrLooseContain(bulk.value.action, "delete") : ssrLooseEqual(bulk.value.action, "delete")) ? " selected" : ""}>Delete (unused only)</option>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</select>`);
        if (bulk.value.action === "category") {
          _push(`<select class="field w-auto py-1" aria-label="Category"><option value=""${ssrIncludeBooleanAttr(Array.isArray(bulk.value.category_id) ? ssrLooseContain(bulk.value.category_id, "") : ssrLooseEqual(bulk.value.category_id, "")) ? " selected" : ""}>Uncategorised</option><!--[-->`);
          ssrRenderList(__props.categories, (c) => {
            _push(`<option${ssrRenderAttr("value", String(c.id))}${ssrIncludeBooleanAttr(Array.isArray(bulk.value.category_id) ? ssrLooseContain(bulk.value.category_id, String(c.id)) : ssrLooseEqual(bulk.value.category_id, String(c.id))) ? " selected" : ""}>${ssrInterpolate(c.name)}</option>`);
          });
          _push(`<!--]--></select>`);
        } else {
          _push(`<!---->`);
        }
        if (bulk.value.action === "tag") {
          _push(`<input${ssrRenderAttr("value", bulk.value.tag)} class="field w-40 py-1" aria-label="Tag" placeholder="tag">`);
        } else {
          _push(`<!---->`);
        }
        _push(`<button type="button" class="btn btn-ghost px-3 py-1">Apply</button><!--]-->`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><ul class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 2xl:grid-cols-6"><!--[-->`);
      ssrRenderList(__props.media.data, (m) => {
        _push(`<li class="${ssrRenderClass([selected.value.has(m.id) ? "ring-2 ring-ink" : "", "card relative overflow-hidden"])}"><input type="checkbox" class="absolute left-2 top-2 z-10 h-4 w-4 accent-ink"${ssrIncludeBooleanAttr(selected.value.has(m.id)) ? " checked" : ""}${ssrRenderAttr("aria-label", `Select ${m.title || "image"}`)}>`);
        _push(ssrRenderComponent(unref(Link), {
          href: `${base}/${m.id}`,
          class: "block"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`<img${ssrRenderAttr("src", m.thumb ?? "")}${ssrRenderAttr("alt", m.alt ?? "")} loading="lazy" class="aspect-square w-full bg-paper-deep object-cover"${_scopeId}><div class="p-2 text-xs"${_scopeId}><p class="truncate font-medium text-sm"${_scopeId}>${ssrInterpolate(m.title || "Untitled")}</p><p class="text-ink-muted"${_scopeId}>${ssrInterpolate(m.width)}×${ssrInterpolate(m.height)} · ${ssrInterpolate(unref(fileSize)(m.size))}</p><p class="text-ink-muted"${_scopeId}>${ssrInterpolate(m.usages ? `Used in ${m.usages}` : "Not used")}`);
              if (m.category) {
                _push2(`<span${_scopeId}> · ${ssrInterpolate(m.category)}</span>`);
              } else {
                _push2(`<!---->`);
              }
              _push2(`</p><p class="mt-1 flex flex-wrap gap-1"${_scopeId}>`);
              if (m.needs_alt) {
                _push2(`<span class="bg-alert px-1 font-semibold text-white"${_scopeId}>No alt text</span>`);
              } else {
                _push2(`<!---->`);
              }
              if (m.is_private) {
                _push2(`<span class="bg-ink px-1 text-white"${_scopeId}>Private</span>`);
              } else {
                _push2(`<!---->`);
              }
              if (m.is_decorative) {
                _push2(`<span class="bg-paper-deep px-1"${_scopeId}>Decorative</span>`);
              } else {
                _push2(`<!---->`);
              }
              _push2(`</p></div>`);
            } else {
              return [
                createVNode("img", {
                  src: m.thumb ?? "",
                  alt: m.alt ?? "",
                  loading: "lazy",
                  class: "aspect-square w-full bg-paper-deep object-cover"
                }, null, 8, ["src", "alt"]),
                createVNode("div", { class: "p-2 text-xs" }, [
                  createVNode("p", { class: "truncate font-medium text-sm" }, toDisplayString(m.title || "Untitled"), 1),
                  createVNode("p", { class: "text-ink-muted" }, toDisplayString(m.width) + "×" + toDisplayString(m.height) + " · " + toDisplayString(unref(fileSize)(m.size)), 1),
                  createVNode("p", { class: "text-ink-muted" }, [
                    createTextVNode(toDisplayString(m.usages ? `Used in ${m.usages}` : "Not used"), 1),
                    m.category ? (openBlock(), createBlock("span", { key: 0 }, " · " + toDisplayString(m.category), 1)) : createCommentVNode("", true)
                  ]),
                  createVNode("p", { class: "mt-1 flex flex-wrap gap-1" }, [
                    m.needs_alt ? (openBlock(), createBlock("span", {
                      key: 0,
                      class: "bg-alert px-1 font-semibold text-white"
                    }, "No alt text")) : createCommentVNode("", true),
                    m.is_private ? (openBlock(), createBlock("span", {
                      key: 1,
                      class: "bg-ink px-1 text-white"
                    }, "Private")) : createCommentVNode("", true),
                    m.is_decorative ? (openBlock(), createBlock("span", {
                      key: 2,
                      class: "bg-paper-deep px-1"
                    }, "Decorative")) : createCommentVNode("", true)
                  ])
                ])
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</li>`);
      });
      _push(`<!--]--></ul>`);
      if (!__props.media.data.length) {
        _push(`<p class="mt-6 text-ink-muted">No images match these filters.</p>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.media.links.length > 3) {
        _push(`<nav class="mt-6 flex flex-wrap gap-1" aria-label="Pages"><!--[-->`);
        ssrRenderList(__props.media.links, (l, i) => {
          ssrRenderVNode(_push, createVNode(resolveDynamicComponent(l.url ? unref(Link) : "span"), {
            key: i,
            href: l.url ?? void 0,
            "preserve-scroll": "",
            class: ["border px-3 py-1 text-sm", l.active ? "border-ink bg-ink text-white" : "border-rule"],
            "aria-current": l.active ? "page" : void 0
          }, null), _parent);
        });
        _push(`<!--]--></nav>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</section><aside class="card h-fit p-4" aria-labelledby="cat-h"><h2 id="cat-h" class="font-serif text-lg">Categories</h2><ul class="mt-2 divide-y divide-rule text-sm"><!--[-->`);
      ssrRenderList(__props.categories, (c) => {
        _push(`<li class="flex items-center gap-2 py-1.5"><button type="button" class="grow text-left hover:underline">${ssrInterpolate(c.name)}</button><span class="text-xs text-ink-muted">${ssrInterpolate(c.count)}</span><button type="button" class="text-xs underline"${ssrRenderAttr("aria-label", `Rename ${c.name}`)}>Rename</button>`);
        if (!c.system && !c.count) {
          _push(`<button type="button" class="text-xs text-alert underline"${ssrRenderAttr("aria-label", `Delete ${c.name}`)}>Delete</button>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</li>`);
      });
      _push(`<!--]--></ul><form class="mt-3 flex gap-2"><label for="nc" class="sr-only">New category</label><input id="nc"${ssrRenderAttr("value", unref(newCat).name)} class="field py-1" placeholder="New category" required maxlength="120"><button class="btn btn-ghost px-3 py-1"${ssrIncludeBooleanAttr(unref(newCat).processing) ? " disabled" : ""}>Add</button></form>`);
      if (unref(newCat).errors.name) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(newCat).errors.name)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</aside></div><!--]-->`);
    };
  }
});
const _sfc_setup$G = _sfc_main$G.setup;
_sfc_main$G.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Media/Index.vue");
  return _sfc_setup$G ? _sfc_setup$G(props, ctx) : void 0;
};
const __vite_glob_0_12 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$G
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$F = /* @__PURE__ */ defineComponent({
  __name: "Show",
  __ssrInlineRender: true,
  props: {
    item: {},
    usages: {},
    categories: {},
    can: {}
  },
  setup(__props) {
    const props = __props;
    const base = `${usePage().props.admin.prefix}/media`;
    `${base}/${props.item.id}`;
    const meta = useForm({
      title: props.item.title ?? "",
      alt: props.item.alt ?? "",
      is_decorative: props.item.is_decorative,
      caption: props.item.caption ?? "",
      description: props.item.description ?? "",
      credit: props.item.credit ?? "",
      source: props.item.source ?? "",
      category_id: props.item.category_id ? String(props.item.category_id) : "",
      tags: props.item.tags.join(", "),
      is_private: props.item.is_private
    });
    const rotate = ref(props.item.crop.rotate ?? 0);
    const crop = ref({ x: props.item.crop.x ?? 0, y: props.item.crop.y ?? 0, w: props.item.crop.w ?? 100, h: props.item.crop.h ?? 100 });
    const focal = ref({ x: props.item.focal_x, y: props.item.focal_y });
    const mode = ref("crop");
    const ratio = ref("free");
    ref();
    const previewSrc = computed(() => `${props.item.master}?rotate=${rotate.value}`);
    ref({ w: 1, h: 1 });
    const savingCrop = ref(false);
    const rep = useForm({ file: null });
    const copied = ref(false);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), {
        title: `${__props.item.title || "Image"} · Media library`
      }, null, _parent));
      _push(`<p class="text-sm">`);
      _push(ssrRenderComponent(unref(Link), {
        href: base,
        class: "link"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Media library`);
          } else {
            return [
              createTextVNode("Media library")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</p><h1 class="mt-1 font-serif text-3xl">${ssrInterpolate(__props.item.title || "Untitled image")}</h1>`);
      if (__props.item.needs_alt) {
        _push(`<p class="mt-3 border-l-4 border-alert bg-[#fbeeec] p-3 text-sm" role="alert">This image has no alternative text. Add it (or mark the image decorative) before it can be used on public pages.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="mt-6 grid gap-6 xl:grid-cols-[1fr_26rem]"><section class="card p-4" aria-labelledby="ed-h"><div class="flex flex-wrap items-center gap-2"><h2 id="ed-h" class="mr-auto font-serif text-xl">Crop, rotate &amp; focal point</h2><div role="radiogroup" aria-label="Editing mode" class="flex text-sm"><button type="button" role="radio"${ssrRenderAttr("aria-checked", mode.value === "crop")} class="${ssrRenderClass([mode.value === "crop" ? "bg-ink text-white" : "", "border border-rule px-3 py-1"])}">Crop</button><button type="button" role="radio"${ssrRenderAttr("aria-checked", mode.value === "focal")} class="${ssrRenderClass([mode.value === "focal" ? "bg-ink text-white" : "", "border border-rule px-3 py-1"])}">Focal point</button></div><label for="ratio" class="sr-only">Aspect ratio</label><select id="ratio" class="field w-auto py-1 text-sm"><option value="free"${ssrIncludeBooleanAttr(Array.isArray(ratio.value) ? ssrLooseContain(ratio.value, "free") : ssrLooseEqual(ratio.value, "free")) ? " selected" : ""}>Free</option><option value="1:1"${ssrIncludeBooleanAttr(Array.isArray(ratio.value) ? ssrLooseContain(ratio.value, "1:1") : ssrLooseEqual(ratio.value, "1:1")) ? " selected" : ""}>1:1 square</option><option value="4:5"${ssrIncludeBooleanAttr(Array.isArray(ratio.value) ? ssrLooseContain(ratio.value, "4:5") : ssrLooseEqual(ratio.value, "4:5")) ? " selected" : ""}>4:5 portrait</option><option value="4:3"${ssrIncludeBooleanAttr(Array.isArray(ratio.value) ? ssrLooseContain(ratio.value, "4:3") : ssrLooseEqual(ratio.value, "4:3")) ? " selected" : ""}>4:3</option><option value="16:9"${ssrIncludeBooleanAttr(Array.isArray(ratio.value) ? ssrLooseContain(ratio.value, "16:9") : ssrLooseEqual(ratio.value, "16:9")) ? " selected" : ""}>16:9 banner</option><option value="21:9"${ssrIncludeBooleanAttr(Array.isArray(ratio.value) ? ssrLooseContain(ratio.value, "21:9") : ssrLooseEqual(ratio.value, "21:9")) ? " selected" : ""}>21:9 wide banner</option></select><button type="button" class="btn btn-ghost px-3 py-1 text-sm">Rotate 90°</button><button type="button" class="btn btn-ghost px-3 py-1 text-sm">Reset crop</button></div><div class="${ssrRenderClass([mode.value === "focal" ? "cursor-crosshair" : "cursor-cell", "relative mt-3 inline-block max-w-full touch-none select-none overflow-hidden"])}"><img${ssrRenderAttr("src", previewSrc.value)} alt="" class="block max-h-[60vh] w-auto max-w-full" draggable="false"><div class="pointer-events-none absolute border-2 border-white outline outline-1 outline-ink" style="${ssrRenderStyle({ left: `${crop.value.x}%`, top: `${crop.value.y}%`, width: `${crop.value.w}%`, height: `${crop.value.h}%`, boxShadow: "0 0 0 9999px rgba(20,33,61,.55)" })}" aria-hidden="true"></div><span class="pointer-events-none absolute h-5 w-5 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-gold shadow" style="${ssrRenderStyle({ left: `${focal.value.x}%`, top: `${focal.value.y}%` })}" aria-hidden="true"></span></div><fieldset class="mt-3 flex flex-wrap gap-3 text-sm"><legend class="sr-only">Crop area and focal point in percent</legend><label>Left % <input${ssrRenderAttr("value", crop.value.x)} type="number" min="0" max="99" step="0.5" class="field w-20 py-1"></label><label>Top % <input${ssrRenderAttr("value", crop.value.y)} type="number" min="0" max="99" step="0.5" class="field w-20 py-1"></label><label>Width % <input${ssrRenderAttr("value", crop.value.w)} type="number" min="1" max="100" step="0.5" class="field w-20 py-1"></label><label>Height % <input${ssrRenderAttr("value", crop.value.h)} type="number" min="1" max="100" step="0.5" class="field w-20 py-1"></label><label>Focal X % <input${ssrRenderAttr("value", focal.value.x)} type="number" min="0" max="100" class="field w-20 py-1"></label><label>Focal Y % <input${ssrRenderAttr("value", focal.value.y)} type="number" min="0" max="100" class="field w-20 py-1"></label></fieldset><p class="mt-2 text-xs text-ink-muted">Drag on the image to crop; choose “Focal point” and click the subject so it stays visible when layouts crop the image. The original is kept, so you can re-crop at any time. All sizes (thumbnail to large, JPEG/PNG and WebP) are regenerated on save.</p><button type="button" class="btn btn-primary mt-3"${ssrIncludeBooleanAttr(savingCrop.value) ? " disabled" : ""}>${ssrInterpolate(savingCrop.value ? "Regenerating…" : "Apply crop & focal point")}</button><h3 class="mt-8 font-serif text-lg">Current published version</h3><img${ssrRenderAttr("src", __props.item.preview ?? "")}${ssrRenderAttr("alt", __props.item.alt ?? "")} class="mt-2 max-h-72 w-auto border border-rule" style="${ssrRenderStyle({ backgroundColor: __props.item.color ?? void 0 })}"><table class="mt-3 w-full text-left text-xs"><caption class="sr-only">Generated sizes</caption><thead><tr><th scope="col" class="py-1">Size</th><th scope="col">Pixels</th><th scope="col">Formats</th></tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.item.variants, (v) => {
        _push(`<tr><td class="py-1"><a${ssrRenderAttr("href", v.url)} target="_blank" class="link">${ssrInterpolate(v.name)}</a></td><td>${ssrInterpolate(v.w)}×${ssrInterpolate(v.h)}</td><td>${ssrInterpolate(v.formats.join(", "))}</td></tr>`);
      });
      _push(`<!--]--></tbody></table></section><div class="space-y-6"><form class="card grid gap-3 p-4" aria-labelledby="md-h"><h2 id="md-h" class="font-serif text-xl">Details</h2><div><label for="m-alt" class="field-label">Alternative text`);
      if (!unref(meta).is_decorative) {
        _push(`<span class="text-alert" aria-hidden="true"> *</span>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</label><textarea id="m-alt" rows="2" class="field" maxlength="500"${ssrIncludeBooleanAttr(unref(meta).is_decorative) ? " disabled" : ""} aria-describedby="m-alt-h">${ssrInterpolate(unref(meta).alt)}</textarea><p id="m-alt-h" class="mt-1 text-xs text-ink-muted">Describe what the image shows for people who cannot see it. Do not start with “Image of”.</p>`);
      if (unref(meta).errors.alt) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(meta).errors.alt)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><label class="flex items-center gap-2 text-sm"><input${ssrIncludeBooleanAttr(Array.isArray(unref(meta).is_decorative) ? ssrLooseContain(unref(meta).is_decorative, null) : unref(meta).is_decorative) ? " checked" : ""} type="checkbox" class="accent-ink"> Decorative only (screen readers skip it)</label><div><label for="m-t" class="field-label">Title</label><input id="m-t"${ssrRenderAttr("value", unref(meta).title)} class="field" maxlength="255"></div><div><label for="m-c" class="field-label">Caption</label><textarea id="m-c" rows="2" class="field" maxlength="1000">${ssrInterpolate(unref(meta).caption)}</textarea></div><div><label for="m-d" class="field-label">Description (internal)</label><textarea id="m-d" rows="2" class="field" maxlength="5000">${ssrInterpolate(unref(meta).description)}</textarea></div><div><label for="m-cr" class="field-label">Copyright / attribution</label><input id="m-cr"${ssrRenderAttr("value", unref(meta).credit)} class="field" maxlength="500" placeholder="e.g. © HRI. Photo: A. Kumar"></div><div><label for="m-s" class="field-label">Photographer / source</label><input id="m-s"${ssrRenderAttr("value", unref(meta).source)} class="field" maxlength="500"></div><div><label for="m-cat" class="field-label">Category</label><select id="m-cat" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(unref(meta).category_id) ? ssrLooseContain(unref(meta).category_id, "") : ssrLooseEqual(unref(meta).category_id, "")) ? " selected" : ""}>—</option><!--[-->`);
      ssrRenderList(__props.categories, (c) => {
        _push(`<option${ssrRenderAttr("value", String(c.id))}${ssrIncludeBooleanAttr(Array.isArray(unref(meta).category_id) ? ssrLooseContain(unref(meta).category_id, String(c.id)) : ssrLooseEqual(unref(meta).category_id, String(c.id))) ? " selected" : ""}>${ssrInterpolate(c.name)}</option>`);
      });
      _push(`<!--]--></select></div><div><label for="m-tg" class="field-label">Tags (comma separated)</label><input id="m-tg"${ssrRenderAttr("value", unref(meta).tags)} class="field"></div><label class="flex items-center gap-2 text-sm"><input${ssrIncludeBooleanAttr(Array.isArray(unref(meta).is_private) ? ssrLooseContain(unref(meta).is_private, null) : unref(meta).is_private) ? " checked" : ""} type="checkbox" class="accent-ink"${ssrIncludeBooleanAttr(__props.usages.length > 0 && !__props.item.is_private) ? " disabled" : ""}> Private (admin portal only${ssrInterpolate(__props.usages.length && !__props.item.is_private ? "; not possible while in use" : "")})</label>`);
      if (unref(meta).errors.is_private) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(meta).errors.is_private)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<button class="btn btn-primary justify-self-start"${ssrIncludeBooleanAttr(unref(meta).processing) ? " disabled" : ""}>Save details</button></form><section class="card p-4" aria-labelledby="us-h"><h2 id="us-h" class="font-serif text-xl">Where this image is used</h2>`);
      if (!__props.usages.length) {
        _push(`<p class="mt-2 text-sm text-ink-muted">Not used anywhere.</p>`);
      } else {
        _push(`<ul class="mt-2 divide-y divide-rule text-sm"><!--[-->`);
        ssrRenderList(__props.usages, (u, i) => {
          _push(`<li class="py-2"><span class="text-xs uppercase tracking-wide text-ink-muted">${ssrInterpolate(u.type)} · ${ssrInterpolate(u.field)}</span><br>`);
          if (u.edit) {
            _push(ssrRenderComponent(unref(Link), {
              href: u.edit,
              class: "link"
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`${ssrInterpolate(u.title)}`);
                } else {
                  return [
                    createTextVNode(toDisplayString(u.title), 1)
                  ];
                }
              }),
              _: 2
            }, _parent));
          } else {
            _push(`<span>${ssrInterpolate(u.title)}</span>`);
          }
          if (u.public) {
            _push(`<a${ssrRenderAttr("href", u.public)} target="_blank" class="ml-2 text-xs underline">view ↗</a>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</li>`);
        });
        _push(`<!--]--></ul>`);
      }
      _push(`</section><form class="card grid gap-3 p-4" aria-labelledby="rp-h"><h2 id="rp-h" class="font-serif text-xl">Replace file</h2><p class="text-sm text-ink-muted">Upload a new version. Every page, profile and post using this image shows the new file immediately; nothing else needs editing.</p><label for="rp-f" class="sr-only">New image file</label><input id="rp-f" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" class="field" required>`);
      if (unref(rep).errors.file) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(rep).errors.file)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<button class="btn btn-ghost justify-self-start"${ssrIncludeBooleanAttr(!unref(rep).file || unref(rep).processing) ? " disabled" : ""}>Replace everywhere</button></form><section class="card p-4 text-sm" aria-labelledby="in-h"><h2 id="in-h" class="font-serif text-xl">File information</h2><dl class="mt-2 grid grid-cols-[8rem_1fr] gap-x-3 gap-y-1"><dt class="text-ink-muted">Dimensions</dt><dd>${ssrInterpolate(__props.item.width)}×${ssrInterpolate(__props.item.height)} px</dd><dt class="text-ink-muted">Uploaded file</dt><dd>${ssrInterpolate(unref(fileSize)(__props.item.size))} · ${ssrInterpolate(__props.item.mime)}</dd><dt class="text-ink-muted">Original name</dt><dd class="break-all">${ssrInterpolate(__props.item.original_name || "—")}</dd><dt class="text-ink-muted">Uploaded</dt><dd>${ssrInterpolate(__props.item.uploaded_at ? new Date(__props.item.uploaded_at).toLocaleString("en-IN") : "—")}`);
      if (__props.item.uploader) {
        _push(`<span> by ${ssrInterpolate(__props.item.uploader)}</span>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</dd><dt class="text-ink-muted">Version</dt><dd>${ssrInterpolate(__props.item.version)}</dd>`);
      if (__props.item.legacy_path) {
        _push(`<dt class="text-ink-muted">Old website URL</dt>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.item.legacy_path) {
        _push(`<dd class="break-all">${ssrInterpolate(__props.item.legacy_path)}</dd>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<dt class="text-ink-muted">Checksum</dt><dd class="break-all font-mono text-xs">${ssrInterpolate(__props.item.sha256.slice(0, 16))}…</dd></dl><p class="mt-3 text-xs text-ink-muted">Stable address for rich text (prefer the editor&#39;s “Insert image” button):</p><div class="mt-1 flex gap-2"><code class="grow break-all bg-paper-deep px-2 py-1 text-xs">${ssrInterpolate(__props.item.embed)}</code><button type="button" class="btn btn-ghost px-2 py-1 text-xs">${ssrInterpolate(copied.value ? "Copied" : "Copy")}</button></div></section>`);
      if (__props.can.delete) {
        _push(`<section class="card p-4" aria-labelledby="dl-h"><h2 id="dl-h" class="font-serif text-xl">Delete</h2>`);
        if (__props.usages.length) {
          _push(`<p class="mt-2 text-sm">This image is in use and cannot be deleted. Remove it from the content listed above first, or use “Replace file”.</p>`);
        } else {
          _push(`<button type="button" class="btn btn-danger mt-2">Delete image</button>`);
        }
        _push(`</section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div></div><!--]-->`);
    };
  }
});
const _sfc_setup$F = _sfc_main$F.setup;
_sfc_main$F.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Media/Show.vue");
  return _sfc_setup$F ? _sfc_setup$F(props, ctx) : void 0;
};
const __vite_glob_0_13 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$F
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$E = /* @__PURE__ */ defineComponent({
  __name: "Menus",
  __ssrInlineRender: true,
  props: {
    menus: {}
  },
  setup(__props) {
    const props = __props;
    usePage().props.admin.prefix;
    const state = reactive(props.menus.map((m) => ({ ...m, items: JSON.parse(JSON.stringify(m.items)) })));
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Menus · HRI Admin" }, null, _parent));
      _push(`<h1 class="font-serif text-3xl">Navigation menus</h1><p class="mt-2 max-w-3xl text-sm text-ink-soft">Up to three levels. Links may be site paths (/about/) or full web addresses. Moving or renaming a page? Add a redirect so old links keep working.</p><!--[-->`);
      ssrRenderList(state, (m) => {
        _push(`<section class="card mt-6 p-5"${ssrRenderAttr("aria-labelledby", `m-${m.id}`)}><div class="flex items-center justify-between"><h2${ssrRenderAttr("id", `m-${m.id}`)} class="font-serif text-xl">${ssrInterpolate(m.label)}</h2><button class="btn btn-primary" type="button">Save menu</button></div><ol class="mt-4 space-y-2"><!--[-->`);
        ssrRenderList(m.items, (it, i) => {
          _push(`<li class="border border-rule p-3"><div class="flex flex-wrap items-end gap-2"><div><label class="field-label"${ssrRenderAttr("for", `l-${m.id}-${i}`)}>Label</label><input${ssrRenderAttr("id", `l-${m.id}-${i}`)}${ssrRenderAttr("value", it.label)} class="field w-56"></div><div class="grow"><label class="field-label"${ssrRenderAttr("for", `u-${m.id}-${i}`)}>Link</label><input${ssrRenderAttr("id", `u-${m.id}-${i}`)}${ssrRenderAttr("value", it.url)} class="field"></div><label class="flex items-center gap-1 text-xs"><input${ssrIncludeBooleanAttr(Array.isArray(it.visible) ? ssrLooseContain(it.visible, null) : it.visible) ? " checked" : ""} type="checkbox" class="accent-ink"> Visible</label><button type="button" class="btn btn-ghost px-2 py-1"${ssrRenderAttr("aria-label", `Move ${it.label} up`)}>↑</button><button type="button" class="btn btn-ghost px-2 py-1"${ssrRenderAttr("aria-label", `Move ${it.label} down`)}>↓</button><button type="button" class="btn btn-ghost px-2 py-1 text-alert">Remove</button></div>`);
          if (it.children.length) {
            _push(`<ol class="mt-2 ml-6 space-y-1 border-l border-rule pl-3"><!--[-->`);
            ssrRenderList(it.children, (c, j) => {
              _push(`<li class="flex flex-wrap items-center gap-2"><label class="sr-only"${ssrRenderAttr("for", `cl-${m.id}-${i}-${j}`)}>Label</label><input${ssrRenderAttr("id", `cl-${m.id}-${i}-${j}`)}${ssrRenderAttr("value", c.label)} class="field w-52 py-1 text-sm"><label class="sr-only"${ssrRenderAttr("for", `cu-${m.id}-${i}-${j}`)}>Link</label><input${ssrRenderAttr("id", `cu-${m.id}-${i}-${j}`)}${ssrRenderAttr("value", c.url)} class="field grow py-1 text-sm">`);
              if (c.children.length) {
                _push(`<span class="text-xs text-ink-muted">+${ssrInterpolate(c.children.length)} sub-links</span>`);
              } else {
                _push(`<!---->`);
              }
              _push(`<button type="button" class="text-xs"${ssrRenderAttr("aria-label", `Move ${c.label} up`)}>↑</button><button type="button" class="text-xs"${ssrRenderAttr("aria-label", `Move ${c.label} down`)}>↓</button><button type="button" class="text-xs text-alert underline">Remove</button></li>`);
            });
            _push(`<!--]--></ol>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<button type="button" class="mt-2 ml-6 text-xs underline">+ Add sub-link</button></li>`);
        });
        _push(`<!--]--></ol><button type="button" class="btn btn-ghost mt-3">+ Add top-level link</button></section>`);
      });
      _push(`<!--]--><!--]-->`);
    };
  }
});
const _sfc_setup$E = _sfc_main$E.setup;
_sfc_main$E.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Menus.vue");
  return _sfc_setup$E ? _sfc_setup$E(props, ctx) : void 0;
};
const __vite_glob_0_14 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$E
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$D = /* @__PURE__ */ defineComponent({
  __name: "GalleryField",
  __ssrInlineRender: true,
  props: /* @__PURE__ */ mergeModels({
    id: {},
    label: {},
    category: {},
    error: {}
  }, {
    "modelValue": {},
    "modelModifiers": {}
  }),
  emits: ["update:modelValue"],
  setup(__props) {
    const model = useModel(__props, "modelValue");
    const prefix = usePage().props.admin.prefix;
    const { map, ensure, put } = useMediaMap(prefix);
    const picker = ref(false);
    const tab = ref("library");
    const announce = ref("");
    onMounted(() => ensure((model.value ?? []).map((i) => i.media)));
    const list = () => model.value ??= [];
    function add(items) {
      put(items);
      const have = new Set(list().map((i) => i.media));
      items.filter((m) => !have.has(m.id)).forEach((m) => list().push({ media: m.id, caption: "" }));
      announce.value = `${items.length} image(s) added`;
    }
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<fieldset${ssrRenderAttrs(mergeProps({
        id: __props.id,
        class: "border border-rule p-3"
      }, _attrs))}><legend class="px-1 text-sm font-semibold">${ssrInterpolate(__props.label)} <span class="font-normal text-ink-muted">(${ssrInterpolate(model.value?.length ?? 0)})</span></legend><p class="sr-only" aria-live="polite">${ssrInterpolate(announce.value)}</p><ol class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3"><!--[-->`);
      ssrRenderList(model.value ?? [], (it, i) => {
        _push(`<li class="flex gap-3 border border-rule bg-white p-2"><img${ssrRenderAttr("src", unref(map)[it.media]?.thumb ?? "")}${ssrRenderAttr("alt", unref(map)[it.media]?.alt ?? "")} class="h-20 w-20 shrink-0 bg-paper-deep object-cover"><div class="min-w-0 grow"><p class="truncate text-xs font-medium">${ssrInterpolate(i + 1)}. ${ssrInterpolate(unref(map)[it.media]?.title ?? "Image")}</p><label${ssrRenderAttr("for", `${__props.id}-cap-${i}`)} class="sr-only">Caption for image ${ssrInterpolate(i + 1)}</label><input${ssrRenderAttr("id", `${__props.id}-cap-${i}`)}${ssrRenderAttr("value", it.caption)} class="field mt-1 py-1 text-xs"${ssrRenderAttr("placeholder", unref(map)[it.media]?.caption || "Caption (optional)")} maxlength="500"><div class="mt-1 flex gap-1 text-xs"><button type="button" class="btn btn-ghost px-2 py-0.5"${ssrIncludeBooleanAttr(i === 0) ? " disabled" : ""}${ssrRenderAttr("aria-label", `Move image ${i + 1} earlier`)}>↑</button><button type="button" class="btn btn-ghost px-2 py-0.5"${ssrIncludeBooleanAttr(i === (model.value?.length ?? 0) - 1) ? " disabled" : ""}${ssrRenderAttr("aria-label", `Move image ${i + 1} later`)}>↓</button><button type="button" class="ml-auto text-alert underline">Remove</button></div></div></li>`);
      });
      _push(`<!--]--></ol><div class="mt-3 flex flex-wrap gap-2"><button type="button" class="btn btn-ghost px-3 py-1 text-sm">Upload images</button><button type="button" class="btn btn-ghost px-3 py-1 text-sm">Add from Media Library</button></div>`);
      if (__props.error) {
        _push(`<p class="field-error" role="alert">${ssrInterpolate(__props.error)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(ssrRenderComponent(_sfc_main$Q, {
        open: picker.value,
        "onUpdate:open": ($event) => picker.value = $event,
        multiple: "",
        category: __props.category,
        "start-tab": tab.value,
        title: `${__props.label}: add images`,
        onSelect: add
      }, null, _parent));
      _push(`</fieldset>`);
    };
  }
});
const _sfc_setup$D = _sfc_main$D.setup;
_sfc_main$D.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Admin/GalleryField.vue");
  return _sfc_setup$D ? _sfc_setup$D(props, ctx) : void 0;
};
const _sfc_main$C = /* @__PURE__ */ defineComponent({
  __name: "FieldInput",
  __ssrInlineRender: true,
  props: /* @__PURE__ */ mergeModels({
    id: {},
    field: {},
    error: {}
  }, {
    "modelValue": {},
    "modelModifiers": {}
  }),
  emits: ["update:modelValue"],
  setup(__props) {
    const props = __props;
    const model = useModel(__props, "modelValue");
    const preview = ref(false);
    const describedBy = computed(() => [props.field.help && `${props.id}-help`, props.error && `${props.id}-err`].filter(Boolean).join(" ") || void 0);
    const toLocal = (v) => v ? v.slice(0, 16).replace(" ", "T") : "";
    const area = ref();
    const inserting = ref(false);
    const esc = (s) => s.replace(/&/g, "&amp;").replace(/"/g, "&quot;").replace(/</g, "&lt;");
    function insertImages(items) {
      const html = items.map((m) => `<img src="${m.embed}" alt="${esc(m.is_decorative ? "" : m.alt ?? "")}">`).join("\n");
      const el = area.value;
      const v = String(model.value ?? "");
      const at = el ? el.selectionStart : v.length;
      model.value = v.slice(0, at) + html + v.slice(el ? el.selectionEnd : at);
      preview.value = false;
    }
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<div${ssrRenderAttrs(_attrs)}>`);
      if (!["boolean", "image", "gallery"].includes(__props.field.type)) {
        _push(`<label${ssrRenderAttr("for", __props.id)} class="field-label">${ssrInterpolate(__props.field.label)}`);
        if (__props.field.required) {
          _push(`<span class="text-alert" aria-hidden="true"> *</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</label>`);
      } else {
        _push(`<!---->`);
      }
      if (["text", "url", "email"].includes(__props.field.type)) {
        _push(`<input${ssrRenderAttr("id", __props.id)}${ssrRenderDynamicModel(__props.field.type === "email" ? "email" : "text", model.value, null)}${ssrRenderAttr("type", __props.field.type === "email" ? "email" : "text")} class="field"${ssrRenderAttr("aria-describedby", describedBy.value)}${ssrRenderAttr("aria-invalid", !!__props.error)}${ssrIncludeBooleanAttr(__props.field.required) ? " required" : ""}>`);
      } else if (__props.field.type === "number") {
        _push(`<input${ssrRenderAttr("id", __props.id)}${ssrRenderAttr("value", model.value)} type="number"${ssrRenderAttr("min", __props.field.min)}${ssrRenderAttr("max", __props.field.max)} class="field w-40"${ssrRenderAttr("aria-describedby", describedBy.value)}>`);
      } else if (__props.field.type === "date") {
        _push(`<input${ssrRenderAttr("id", __props.id)}${ssrRenderAttr("value", model.value ? String(model.value).slice(0, 10) : "")} type="date" class="field w-56"${ssrRenderAttr("aria-describedby", describedBy.value)}>`);
      } else if (__props.field.type === "datetime") {
        _push(`<input${ssrRenderAttr("id", __props.id)}${ssrRenderAttr("value", toLocal(model.value))} type="datetime-local" class="field w-64"${ssrRenderAttr("aria-describedby", describedBy.value)}>`);
      } else if (__props.field.type === "textarea") {
        _push(`<textarea${ssrRenderAttr("id", __props.id)} rows="4" class="field"${ssrRenderAttr("aria-describedby", describedBy.value)}>${ssrInterpolate(model.value)}</textarea>`);
      } else if (__props.field.type === "select") {
        _push(`<select${ssrRenderAttr("id", __props.id)} class="field"${ssrRenderAttr("aria-describedby", describedBy.value)}>`);
        if (!__props.field.required) {
          _push(`<option${ssrRenderAttr("value", null)}${ssrIncludeBooleanAttr(Array.isArray(model.value) ? ssrLooseContain(model.value, null) : ssrLooseEqual(model.value, null)) ? " selected" : ""}>—</option>`);
        } else {
          _push(`<!---->`);
        }
        _push(`<!--[-->`);
        ssrRenderList(__props.field.options, (l, k) => {
          _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(model.value) ? ssrLooseContain(model.value, k) : ssrLooseEqual(model.value, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
        });
        _push(`<!--]--></select>`);
      } else if (__props.field.type === "boolean") {
        _push(`<label class="flex items-center gap-2 text-sm font-medium"><input${ssrRenderAttr("id", __props.id)}${ssrIncludeBooleanAttr(Array.isArray(model.value) ? ssrLooseContain(model.value, null) : model.value) ? " checked" : ""} type="checkbox" class="h-4 w-4 accent-ink"> ${ssrInterpolate(__props.field.label)}</label>`);
      } else if (__props.field.type === "image") {
        _push(ssrRenderComponent(_sfc_main$O, {
          id: __props.id,
          modelValue: model.value,
          "onUpdate:modelValue": ($event) => model.value = $event,
          label: __props.field.label,
          required: __props.field.required,
          category: __props.field.category,
          help: __props.field.help,
          error: __props.error
        }, null, _parent));
      } else if (__props.field.type === "gallery") {
        _push(ssrRenderComponent(_sfc_main$D, {
          id: __props.id,
          modelValue: model.value,
          "onUpdate:modelValue": ($event) => model.value = $event,
          label: __props.field.label,
          category: __props.field.category,
          error: __props.error
        }, null, _parent));
      } else if (__props.field.type === "html") {
        _push(`<div><div class="mb-1 flex gap-2 text-xs" role="tablist"><button type="button" role="tab"${ssrRenderAttr("aria-selected", !preview.value)} class="${ssrRenderClass([!preview.value ? "bg-ink text-white" : "bg-paper-deep", "px-2 py-1"])}">HTML</button><button type="button" role="tab"${ssrRenderAttr("aria-selected", preview.value)} class="${ssrRenderClass([preview.value ? "bg-ink text-white" : "bg-paper-deep", "px-2 py-1"])}">Preview</button><button type="button" class="ml-auto bg-paper-deep px-2 py-1">Insert image…</button></div>`);
        _push(ssrRenderComponent(_sfc_main$Q, {
          open: inserting.value,
          "onUpdate:open": ($event) => inserting.value = $event,
          multiple: "",
          title: `Insert image into ${__props.field.label}`,
          onSelect: insertImages
        }, null, _parent));
        _push(`<textarea${ssrRenderAttr("id", __props.id)} rows="12" class="field font-mono text-sm"${ssrRenderAttr("aria-describedby", describedBy.value)} style="${ssrRenderStyle(!preview.value ? null : { display: "none" })}">${ssrInterpolate(model.value)}</textarea><div class="prose-hri max-h-96 overflow-auto border border-rule bg-white p-4 !text-base" style="${ssrRenderStyle(preview.value ? null : { display: "none" })}">${model.value ?? ""}</div><p class="mt-1 text-xs text-ink-muted">Allowed: headings, paragraphs, lists, links, tables, emphasis, and images from the Media Library (use “Insert image…”). Scripts, styles and embedded code are removed automatically.</p></div>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.field.help && __props.field.type !== "image") {
        _push(`<p${ssrRenderAttr("id", `${__props.id}-help`)} class="mt-1 text-xs text-ink-muted">${ssrInterpolate(__props.field.help)}</p>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.error && !["image", "gallery"].includes(__props.field.type)) {
        _push(`<p${ssrRenderAttr("id", `${__props.id}-err`)} class="field-error" role="alert">${ssrInterpolate(__props.error)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div>`);
    };
  }
});
const _sfc_setup$C = _sfc_main$C.setup;
_sfc_main$C.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Admin/FieldInput.vue");
  return _sfc_setup$C ? _sfc_setup$C(props, ctx) : void 0;
};
const _sfc_main$B = /* @__PURE__ */ defineComponent({
  __name: "SectionBuilder",
  __ssrInlineRender: true,
  props: /* @__PURE__ */ mergeModels({
    types: {},
    errors: {}
  }, {
    "modelValue": { required: true },
    "modelModifiers": {}
  }),
  emits: ["update:modelValue"],
  setup(__props) {
    const props = __props;
    const sections = useModel(__props, "modelValue");
    const adding = ref(Object.keys(props.types)[0]);
    const announce = ref("");
    const err = (i, path) => props.errors[`sections.${i}.data.${path}`];
    const errPrefix = (i, path) => Object.entries(props.errors).find(([k]) => k.startsWith(`sections.${i}.data.${path}.`))?.[1];
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<div${ssrRenderAttrs(_attrs)}><p class="sr-only" aria-live="polite">${ssrInterpolate(announce.value)}</p><ol class="space-y-4"><!--[-->`);
      ssrRenderList(sections.value, (s, i) => {
        _push(`<li class="border border-rule bg-white"><div class="flex flex-wrap items-center justify-between gap-2 border-b border-rule bg-paper-deep px-4 py-2"><p class="text-sm font-semibold">${ssrInterpolate(i + 1)}. ${ssrInterpolate(__props.types[s.type]?.label ?? s.type)} `);
        if (!s.visible) {
          _push(`<span class="ml-2 text-xs font-normal text-ink-muted">(hidden)</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</p><div class="flex gap-1 text-xs"><label class="mr-2 flex items-center gap-1"><input${ssrIncludeBooleanAttr(Array.isArray(s.visible) ? ssrLooseContain(s.visible, null) : s.visible) ? " checked" : ""} type="checkbox" class="accent-ink"> Visible</label><button type="button" class="btn btn-ghost px-2 py-1"${ssrIncludeBooleanAttr(i === 0) ? " disabled" : ""}${ssrRenderAttr("aria-label", `Move section ${i + 1} up`)}>↑</button><button type="button" class="btn btn-ghost px-2 py-1"${ssrIncludeBooleanAttr(i === sections.value.length - 1) ? " disabled" : ""}${ssrRenderAttr("aria-label", `Move section ${i + 1} down`)}>↓</button><button type="button" class="btn btn-ghost px-2 py-1 text-alert"${ssrRenderAttr("aria-label", `Remove section ${i + 1}`)}>Remove</button></div></div><div class="grid gap-4 p-4"><!--[-->`);
        ssrRenderList(__props.types[s.type]?.fields ?? {}, (f, key) => {
          _push(`<!--[-->`);
          if (f.type === "repeater") {
            _push(`<fieldset class="border border-dashed border-rule p-3"><legend class="px-1 text-sm font-semibold">${ssrInterpolate(f.label)}</legend><!--[-->`);
            ssrRenderList(s.data[key] ?? [], (row, r) => {
              _push(`<div class="mb-3 grid gap-3 border-b border-rule pb-3 md:grid-cols-2"><!--[-->`);
              ssrRenderList(f.fields, (sf, sk) => {
                _push(ssrRenderComponent(_sfc_main$C, {
                  id: `s${s.id}-${key}-${r}-${sk}`,
                  key: sk,
                  modelValue: row[sk],
                  "onUpdate:modelValue": ($event) => row[sk] = $event,
                  field: sf,
                  error: err(i, `${key}.${r}.${sk}`),
                  class: sf.type === "image" ? "md:col-span-2" : ""
                }, null, _parent));
              });
              _push(`<!--]--><button type="button" class="justify-self-start text-xs text-alert underline">Remove item</button></div>`);
            });
            _push(`<!--]--><button type="button" class="btn btn-ghost px-2 py-1 text-xs">+ Add item</button></fieldset>`);
          } else {
            _push(ssrRenderComponent(_sfc_main$C, {
              id: `s${s.id}-${key}`,
              modelValue: s.data[key],
              "onUpdate:modelValue": ($event) => s.data[key] = $event,
              field: f,
              error: err(i, key) ?? errPrefix(i, key)
            }, null, _parent));
          }
          _push(`<!--]-->`);
        });
        _push(`<!--]--></div></li>`);
      });
      _push(`<!--]--></ol><div class="mt-4 flex items-end gap-2"><div><label for="add-section" class="field-label">Add a section</label><select id="add-section" class="field"><!--[-->`);
      ssrRenderList(__props.types, (t, k) => {
        _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(adding.value) ? ssrLooseContain(adding.value, k) : ssrLooseEqual(adding.value, k)) ? " selected" : ""}>${ssrInterpolate(t.label)}</option>`);
      });
      _push(`<!--]--></select></div><button type="button" class="btn btn-ghost">Add</button></div></div>`);
    };
  }
});
const _sfc_setup$B = _sfc_main$B.setup;
_sfc_main$B.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Admin/SectionBuilder.vue");
  return _sfc_setup$B ? _sfc_setup$B(props, ctx) : void 0;
};
const _sfc_main$A = /* @__PURE__ */ defineComponent({
  __name: "WorkflowPanel",
  __ssrInlineRender: true,
  props: {
    base: {},
    wf: {}
  },
  setup(__props) {
    const labels = { submit: "Submit for review", start_review: "Start review", approve: "Approve", reject: "Return to author", publish: "Publish", unpublish: "Unpublish", archive: "Archive", restore: "Restore from archive" };
    const form = useForm({ action: "", comment: "" });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<aside${ssrRenderAttrs(mergeProps({
        class: "space-y-6",
        "aria-label": "Publishing workflow"
      }, _attrs))}><section class="card p-4"><h2 class="eyebrow">Status</h2><p class="mt-1 font-serif text-2xl">${ssrInterpolate(__props.wf.statusLabel)}</p><p class="mt-1 text-xs text-ink-muted">Draft → Submitted → Under review → Approved → Published</p>`);
      if (__props.wf.publicUrl && __props.wf.status === "published") {
        _push(`<a${ssrRenderAttr("href", __props.wf.publicUrl)} target="_blank" class="link mt-2 inline-block text-sm">View live page</a>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.wf.actions.length) {
        _push(`<div class="mt-4 space-y-2"><label for="wf-c" class="field-label">Comment for the record</label><textarea id="wf-c" rows="3" class="field text-sm">${ssrInterpolate(unref(form).comment)}</textarea>`);
        if (unref(form).errors.comment || unref(form).errors.action) {
          _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.comment || unref(form).errors.action)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`<div class="flex flex-wrap gap-2"><!--[-->`);
        ssrRenderList(__props.wf.actions, (a) => {
          _push(`<button type="button"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""} class="${ssrRenderClass([a === "publish" || a === "approve" ? "btn-primary" : a === "reject" ? "btn-danger" : "btn-ghost", "btn px-3 py-1.5 text-sm"])}">${ssrInterpolate(labels[a] ?? a)}</button>`);
        });
        _push(`<!--]--></div></div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</section><section class="card p-4"><h2 class="eyebrow">Review history</h2><ol class="mt-2 space-y-2 text-sm"><!--[-->`);
      ssrRenderList(__props.wf.comments, (c, i) => {
        _push(`<li class="border-l-2 border-rule pl-3"><p><strong>${ssrInterpolate(labels[c.action] ?? c.action)}</strong> · ${ssrInterpolate(c.user ?? "system")}</p><p class="text-xs text-ink-muted">${ssrInterpolate(unref(fmtDateTime)(c.at))}</p>`);
        if (c.body) {
          _push(`<p class="mt-1">${ssrInterpolate(c.body)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</li>`);
      });
      _push(`<!--]-->`);
      if (!__props.wf.comments.length) {
        _push(`<li class="text-ink-muted">No activity yet.</li>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</ol></section><section class="card p-4"><h2 class="eyebrow">Versions</h2><ol class="mt-2 divide-y divide-rule text-sm"><!--[-->`);
      ssrRenderList(__props.wf.revisions, (r) => {
        _push(`<li class="flex items-center justify-between gap-2 py-2"><span>v${ssrInterpolate(r.version)} · ${ssrInterpolate(r.note)}<br><span class="text-xs text-ink-muted">${ssrInterpolate(r.user ?? "system")}, ${ssrInterpolate(unref(fmtDateTime)(r.at))}</span></span><button type="button" class="text-xs underline">Restore</button></li>`);
      });
      _push(`<!--]--></ol></section></aside>`);
    };
  }
});
const _sfc_setup$A = _sfc_main$A.setup;
_sfc_main$A.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Admin/WorkflowPanel.vue");
  return _sfc_setup$A ? _sfc_setup$A(props, ctx) : void 0;
};
const _sfc_main$z = /* @__PURE__ */ defineComponent({
  __name: "Form",
  __ssrInlineRender: true,
  props: {
    resource: {},
    fields: {},
    sectionTypes: {},
    record: {},
    workflow: {},
    media: {}
  },
  setup(__props) {
    const props = __props;
    provideMediaMap(props.media);
    const index = `${usePage().props.admin.prefix}/content/${props.resource.key}`;
    const base = props.record.id ? `${index}/${props.record.id}` : index;
    const initial = Object.fromEntries(Object.entries(props.fields).map(([k, f]) => [k, props.record[k] ?? (f.type === "sections" ? [] : f.type === "seo" ? {} : f.type === "gallery" ? [] : f.type === "boolean" ? k === "is_public" : f.type === "select" && f.options ? Object.keys(f.options)[0] ?? null : null)]));
    const form = useForm(initial);
    const sectionErrors = () => form.errors;
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), {
        title: `${__props.record.id ? "Edit" : "New"} ${__props.resource.singular} · HRI Admin`
      }, null, _parent));
      _push(`<p class="text-sm">`);
      _push(ssrRenderComponent(unref(Link), {
        href: index,
        class: "link"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`${ssrInterpolate(__props.resource.label)}`);
          } else {
            return [
              createTextVNode(toDisplayString(__props.resource.label), 1)
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</p><h1 class="mt-1 font-serif text-3xl">${ssrInterpolate(__props.record.id ? __props.record.title || __props.record.name || __props.record.reference_no || `Edit ${__props.resource.singular}` : `New ${__props.resource.singular.toLowerCase()}`)}</h1><div class="mt-6 grid gap-8 xl:grid-cols-[1fr_22rem]"><form class="space-y-6" novalidate><fieldset${ssrIncludeBooleanAttr(!__props.resource.can.edit) ? " disabled" : ""} class="card grid gap-5 p-5 md:grid-cols-2"><legend class="sr-only">Details</legend><!--[-->`);
      ssrRenderList(__props.fields, (f, k) => {
        _push(`<!--[-->`);
        if (f.type === "sections") {
          _push(`<div class="md:col-span-2"><h2 class="mb-3 font-serif text-xl">${ssrInterpolate(f.label)}</h2>`);
          if (unref(form).errors.sections) {
            _push(`<p class="field-error" role="alert">${ssrInterpolate(unref(form).errors.sections)}</p>`);
          } else {
            _push(`<!---->`);
          }
          _push(ssrRenderComponent(_sfc_main$B, {
            modelValue: unref(form)[k],
            "onUpdate:modelValue": ($event) => unref(form)[k] = $event,
            types: __props.sectionTypes,
            errors: sectionErrors()
          }, null, _parent));
          _push(`</div>`);
        } else if (f.type === "seo") {
          _push(`<fieldset class="grid gap-3 border border-rule p-4 md:col-span-2"><legend class="px-1 text-sm font-semibold">${ssrInterpolate(f.label)}</legend>`);
          _push(ssrRenderComponent(_sfc_main$C, {
            id: `${k}-d`,
            modelValue: unref(form)[k].description,
            "onUpdate:modelValue": ($event) => unref(form)[k].description = $event,
            field: { type: "textarea", label: "Search description (max 300 characters)" }
          }, null, _parent));
          _push(ssrRenderComponent(_sfc_main$C, {
            id: `${k}-i`,
            modelValue: unref(form)[k].og_image,
            "onUpdate:modelValue": ($event) => unref(form)[k].og_image = $event,
            field: { type: "image", label: "Social sharing image (optional; defaults to the first image on the page)", category: "homepage" }
          }, null, _parent));
          _push(ssrRenderComponent(_sfc_main$C, {
            id: `${k}-n`,
            modelValue: unref(form)[k].noindex,
            "onUpdate:modelValue": ($event) => unref(form)[k].noindex = $event,
            field: { type: "boolean", label: "Hide from search engines" }
          }, null, _parent));
          _push(`</fieldset>`);
        } else {
          _push(ssrRenderComponent(_sfc_main$C, {
            id: `f-${k}`,
            modelValue: unref(form)[k],
            "onUpdate:modelValue": ($event) => unref(form)[k] = $event,
            field: f,
            error: unref(form).errors[k],
            class: ["html", "textarea", "image", "gallery"].includes(f.type) || k === "title" ? "md:col-span-2" : ""
          }, null, _parent));
        }
        _push(`<!--]-->`);
      });
      _push(`<!--]--></fieldset>`);
      if (__props.resource.can.edit) {
        _push(`<div class="flex flex-wrap items-center gap-3"><button type="submit" class="btn btn-primary"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""}>${ssrInterpolate(__props.record.id ? "Save changes" : "Create")}</button>`);
        if (__props.record.id && __props.resource.key === "pages") {
          _push(`<a${ssrRenderAttr("href", `${unref(base)}/preview`)} target="_blank" class="btn btn-ghost">Preview</a>`);
        } else {
          _push(`<!---->`);
        }
        if (unref(form).isDirty) {
          _push(`<span class="text-sm text-ink-muted">Unsaved changes</span>`);
        } else {
          _push(`<!---->`);
        }
        if (__props.record.id && __props.resource.can.delete) {
          _push(`<button type="button" class="btn btn-danger ml-auto">Delete</button>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div>`);
      } else {
        _push(`<!---->`);
      }
      if (Object.keys(unref(form).errors).length) {
        _push(`<p class="field-error" role="alert">Please correct the highlighted fields.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</form>`);
      if (__props.workflow) {
        _push(ssrRenderComponent(_sfc_main$A, {
          base: unref(base),
          wf: __props.workflow
        }, null, _parent));
      } else {
        _push(`<!---->`);
      }
      _push(`</div><!--]-->`);
    };
  }
});
const _sfc_setup$z = _sfc_main$z.setup;
_sfc_main$z.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Resource/Form.vue");
  return _sfc_setup$z ? _sfc_setup$z(props, ctx) : void 0;
};
const __vite_glob_0_15 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$z
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$y = /* @__PURE__ */ defineComponent({
  __name: "Index",
  __ssrInlineRender: true,
  props: {
    resource: {},
    rows: {},
    filters: {}
  },
  setup(__props) {
    const props = __props;
    const base = `${usePage().props.admin.prefix}/content/${props.resource.key}`;
    const q = ref(props.filters.q ?? "");
    const status = ref(props.filters.status ?? "");
    const head = (c) => c.replace(/_/g, " ").replace(/\b\w/g, (m) => m.toUpperCase());
    const statuses = { draft: "Draft", submitted: "Submitted", under_review: "Under review", approved: "Approved", published: "Published", archived: "Archived" };
    const badge = { draft: "bg-paper-deep", submitted: "bg-[#fff4d6]", under_review: "bg-[#fff4d6]", approved: "bg-sky-wash", published: "bg-[#e2f0e4]", archived: "bg-[#eee]" };
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), {
        title: `${__props.resource.label} · HRI Admin`
      }, null, _parent));
      _push(`<div class="flex flex-wrap items-center justify-between gap-4"><h1 class="font-serif text-3xl">${ssrInterpolate(__props.resource.label)}</h1>`);
      if (__props.resource.can.edit) {
        _push(ssrRenderComponent(unref(Link), {
          href: `${base}/create`,
          class: "btn btn-primary"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`New ${ssrInterpolate(__props.resource.singular.toLowerCase())}`);
            } else {
              return [
                createTextVNode("New " + toDisplayString(__props.resource.singular.toLowerCase()), 1)
              ];
            }
          }),
          _: 1
        }, _parent));
      } else {
        _push(`<!---->`);
      }
      _push(`</div><form role="search" class="mt-6 flex flex-wrap items-end gap-3"><div><label for="rq" class="field-label">Search</label><input id="rq"${ssrRenderAttr("value", q.value)} type="search" class="field w-72"></div>`);
      if (__props.resource.workflow) {
        _push(`<div><label for="rs" class="field-label">Status</label><select id="rs" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(status.value) ? ssrLooseContain(status.value, "") : ssrLooseEqual(status.value, "")) ? " selected" : ""}>Any</option><!--[-->`);
        ssrRenderList(statuses, (l, k) => {
          _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(status.value) ? ssrLooseContain(status.value, k) : ssrLooseEqual(status.value, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
        });
        _push(`<!--]--></select></div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<button class="btn btn-ghost" type="submit">Filter</button></form><div class="mt-6 overflow-x-auto border border-rule bg-white"><table class="w-full text-left text-sm"><caption class="sr-only">${ssrInterpolate(__props.resource.label)}, ${ssrInterpolate(__props.rows.total)} records</caption><thead class="bg-paper-deep"><tr><!--[-->`);
      ssrRenderList(__props.resource.columns, (c) => {
        _push(`<th scope="col" class="p-3 font-semibold">${ssrInterpolate(head(c))}</th>`);
      });
      _push(`<!--]--></tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.rows.data, (r) => {
        _push(`<tr class="hover:bg-paper"><!--[-->`);
        ssrRenderList(__props.resource.columns, (c, i) => {
          _push(`<td class="p-3">`);
          if (i === 0) {
            _push(ssrRenderComponent(unref(Link), {
              href: `${base}/${r.id}`,
              class: "link font-medium"
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`${ssrInterpolate(r[c] || "(untitled)")}`);
                } else {
                  return [
                    createTextVNode(toDisplayString(r[c] || "(untitled)"), 1)
                  ];
                }
              }),
              _: 2
            }, _parent));
          } else if (c === "status") {
            _push(`<span class="${ssrRenderClass([badge[r[c]], "px-2 py-0.5 text-xs font-semibold"])}">${ssrInterpolate(statuses[r[c]] ?? r[c])}</span>`);
          } else {
            _push(`<!--[-->${ssrInterpolate(r[c])}<!--]-->`);
          }
          _push(`</td>`);
        });
        _push(`<!--]--></tr>`);
      });
      _push(`<!--]-->`);
      if (!__props.rows.data.length) {
        _push(`<tr><td${ssrRenderAttr("colspan", __props.resource.columns.length)} class="p-6 text-ink-muted">No records.</td></tr>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</tbody></table></div>`);
      _push(ssrRenderComponent(_sfc_main$L, {
        links: __props.rows.links
      }, null, _parent));
      _push(`<!--]-->`);
    };
  }
});
const _sfc_setup$y = _sfc_main$y.setup;
_sfc_main$y.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Resource/Index.vue");
  return _sfc_setup$y ? _sfc_setup$y(props, ctx) : void 0;
};
const __vite_glob_0_16 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$y
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$x = /* @__PURE__ */ defineComponent({
  __name: "Audit",
  __ssrInlineRender: true,
  props: {
    logs: {},
    event: {}
  },
  setup(__props) {
    const props = __props;
    usePage().props.admin.prefix;
    const ev = ref(props.event ?? "");
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Audit log · HRI Admin" }, null, _parent));
      _push(`<h1 class="font-serif text-3xl">Audit log</h1><p class="mt-2 text-sm text-ink-soft">Append-only record of every administrative change. Retained for at least one year and mirrored to the central log server.</p><form role="search" class="mt-4 flex items-end gap-2"><div><label for="ae" class="field-label">Event starts with</label><input id="ae"${ssrRenderAttr("value", ev.value)} class="field w-64" placeholder="e.g. security., content.publish"></div><button class="btn btn-ghost">Filter</button></form><div class="mt-6 overflow-x-auto border border-rule bg-white"><table class="w-full text-left text-sm"><thead class="bg-paper-deep"><tr><th scope="col" class="p-3">Time</th><th scope="col" class="p-3">User</th><th scope="col" class="p-3">Event</th><th scope="col" class="p-3">Subject</th><th scope="col" class="p-3">IP</th><th scope="col" class="p-3">Details</th></tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.logs.data, (l) => {
        _push(`<tr class="align-top"><td class="p-3 whitespace-nowrap">${ssrInterpolate(unref(fmtDateTime)(l.at))}</td><td class="p-3">${ssrInterpolate(l.user ?? "system")}</td><td class="p-3 font-mono text-xs">${ssrInterpolate(l.event)}</td><td class="p-3">${ssrInterpolate(l.subject)}</td><td class="p-3 font-mono text-xs">${ssrInterpolate(l.ip)}</td><td class="p-3">`);
        if (l.old || l.new) {
          _push(`<details><summary class="cursor-pointer underline">changes</summary><pre class="mt-2 max-w-md overflow-auto bg-paper-deep p-2 text-xs">${ssrInterpolate(JSON.stringify({ before: l.old, after: l.new }, null, 1))}</pre></details>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td></tr>`);
      });
      _push(`<!--]--></tbody></table></div>`);
      _push(ssrRenderComponent(_sfc_main$L, {
        links: __props.logs.links
      }, null, _parent));
      _push(`<!--]-->`);
    };
  }
});
const _sfc_setup$x = _sfc_main$x.setup;
_sfc_main$x.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Security/Audit.vue");
  return _sfc_setup$x ? _sfc_setup$x(props, ctx) : void 0;
};
const __vite_glob_0_17 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$x
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$w = /* @__PURE__ */ defineComponent({
  __name: "Index",
  __ssrInlineRender: true,
  props: {
    events: {},
    summary: {},
    topDeniedIps: {},
    sessions: {},
    networks: {},
    configNetworks: {},
    enforced: { type: Boolean },
    yourIp: {},
    users: {},
    outcome: {}
  },
  setup(__props) {
    usePage().props.admin.prefix;
    const form = useForm({ cidr: "", label: "", user_id: null, is_emergency: false, expires_at: "", justification: "" });
    const tone2 = { success: "text-success", failed: "text-alert", "2fa_failed": "text-alert", ip_denied: "text-alert", locked: "text-alert", throttled: "text-alert" };
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Security centre · HRI Admin" }, null, _parent));
      _push(`<h1 class="font-serif text-3xl">Security centre</h1>`);
      if (!__props.enforced) {
        _push(`<p class="mt-4 border-l-4 border-alert bg-[#fbeeec] p-3 text-sm" role="alert"><strong>IP binding is disabled</strong> (HRI_ENFORCE_IP_BINDING=false). Enable it in production.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<section class="mt-6 grid gap-px border border-rule bg-rule md:grid-cols-6" aria-label="Last 7 days"><!--[-->`);
      ssrRenderList(__props.summary, (n, k) => {
        _push(`<div class="bg-white p-4"><p class="text-xs uppercase tracking-wider text-ink-muted">${ssrInterpolate(String(k).replace("_", " "))} (7 days)</p><p class="${ssrRenderClass([tone2[k], "font-serif text-3xl"])}">${ssrInterpolate(n)}</p></div>`);
      });
      _push(`<!--]--></section><section class="card mt-8 p-5" aria-labelledby="nets"><h2 id="nets" class="font-serif text-xl">Trusted networks (IP binding)</h2><p class="mt-1 text-sm text-ink-soft">Your current address: <code class="bg-paper-deep px-1">${ssrInterpolate(__props.yourIp)}</code>. Institution-wide ranges from server configuration: <code class="bg-paper-deep px-1">${ssrInterpolate(__props.configNetworks.join(", ") || "none")}</code></p><table class="mt-4 w-full text-left text-sm"><thead class="bg-paper-deep"><tr><th scope="col" class="p-2">Range</th><th scope="col" class="p-2">Label</th><th scope="col" class="p-2">Applies to</th><th scope="col" class="p-2">Expires</th><th scope="col" class="p-2"><span class="sr-only">Actions</span></th></tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.networks, (n) => {
        _push(`<tr class="${ssrRenderClass(n.expired && "opacity-50")}"><td class="p-2 font-mono">${ssrInterpolate(n.cidr)}</td><td class="p-2">${ssrInterpolate(n.label)} `);
        if (n.emergency) {
          _push(`<span class="ml-1 bg-alert px-1.5 text-xs font-bold text-white">EMERGENCY</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td><td class="p-2">${ssrInterpolate(n.user ?? "Whole institution")}</td><td class="p-2">${ssrInterpolate(n.expires ? unref(fmtDateTime)(n.expires) : "never")}</td><td class="p-2 text-right"><button type="button" class="text-alert underline">Remove</button></td></tr>`);
      });
      _push(`<!--]--></tbody></table><form class="mt-5 grid gap-3 border-t border-rule pt-5 md:grid-cols-3"><div><label for="nc" class="field-label">IP or CIDR range</label><input id="nc"${ssrRenderAttr("value", unref(form).cidr)} class="field font-mono" placeholder="203.0.113.10/32">`);
      if (unref(form).errors.cidr) {
        _push(`<p class="field-error">${ssrInterpolate(unref(form).errors.cidr)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div><label for="nl" class="field-label">Label</label><input id="nl"${ssrRenderAttr("value", unref(form).label)} class="field" placeholder="HRI campus gateway"></div><div><label for="nu" class="field-label">Applies to</label><select id="nu" class="field"><option${ssrRenderAttr("value", null)}${ssrIncludeBooleanAttr(Array.isArray(unref(form).user_id) ? ssrLooseContain(unref(form).user_id, null) : ssrLooseEqual(unref(form).user_id, null)) ? " selected" : ""}>Whole institution</option><!--[-->`);
      ssrRenderList(__props.users, (u) => {
        _push(`<option${ssrRenderAttr("value", u.id)}${ssrIncludeBooleanAttr(Array.isArray(unref(form).user_id) ? ssrLooseContain(unref(form).user_id, u.id) : ssrLooseEqual(unref(form).user_id, u.id)) ? " selected" : ""}>${ssrInterpolate(u.name)} only</option>`);
      });
      _push(`<!--]--></select></div><div class="md:col-span-2"><label for="nj" class="field-label">Justification (recorded)</label><input id="nj"${ssrRenderAttr("value", unref(form).justification)} class="field">`);
      if (unref(form).errors.justification) {
        _push(`<p class="field-error">${ssrInterpolate(unref(form).errors.justification)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><div class="space-y-2"><label class="flex items-center gap-2 text-sm"><input${ssrIncludeBooleanAttr(Array.isArray(unref(form).is_emergency) ? ssrLooseContain(unref(form).is_emergency, null) : unref(form).is_emergency) ? " checked" : ""} type="checkbox" class="accent-ink"> Emergency access (max 72 h)</label><div><label for="ne" class="field-label">Expires</label><input id="ne"${ssrRenderAttr("value", unref(form).expires_at)} type="datetime-local" class="field">`);
      if (unref(form).errors.expires_at) {
        _push(`<p class="field-error">${ssrInterpolate(unref(form).errors.expires_at)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div></div><div class="md:col-span-3"><button class="btn btn-primary"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""}>Add network</button> <span class="ml-2 text-xs text-ink-muted">Security administrators are notified of every change.</span></div></form></section><section class="card mt-8 p-5" aria-labelledby="sess"><h2 id="sess" class="font-serif text-xl">Active admin sessions</h2><table class="mt-3 w-full text-left text-sm"><thead class="bg-paper-deep"><tr><th scope="col" class="p-2">User</th><th scope="col" class="p-2">IP</th><th scope="col" class="p-2">Browser</th><th scope="col" class="p-2">Last activity</th><th scope="col" class="p-2"><span class="sr-only">Actions</span></th></tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.sessions, (s) => {
        _push(`<tr><td class="p-2">${ssrInterpolate(s.user)}</td><td class="p-2 font-mono">${ssrInterpolate(s.ip)}</td><td class="p-2">${ssrInterpolate(s.agent)}</td><td class="p-2">${ssrInterpolate(unref(fmtDateTime)(s.last))}</td><td class="p-2 text-right">`);
        if (s.current) {
          _push(`<span class="text-xs text-ink-muted">this session</span>`);
        } else {
          _push(`<button type="button" class="text-alert underline">End</button>`);
        }
        _push(`</td></tr>`);
      });
      _push(`<!--]--></tbody></table></section><div class="mt-8 grid gap-8 xl:grid-cols-[1fr_18rem]"><section class="card p-5" aria-labelledby="ev"><div class="flex flex-wrap items-center justify-between gap-3"><h2 id="ev" class="font-serif text-xl">Authentication events</h2><label class="text-sm">Show <select${ssrRenderAttr("value", __props.outcome ?? "")} class="field ml-1 inline-block w-auto py-1"><option value="">all</option><!--[-->`);
      ssrRenderList(["success", "failed", "2fa_failed", "ip_denied", "locked", "throttled", "timeout", "logout"], (o) => {
        _push(`<option${ssrRenderAttr("value", o)}>${ssrInterpolate(o)}</option>`);
      });
      _push(`<!--]--></select></label></div><table class="mt-3 w-full text-left text-sm"><thead class="bg-paper-deep"><tr><th scope="col" class="p-2">Time</th><th scope="col" class="p-2">Account</th><th scope="col" class="p-2">Outcome</th><th scope="col" class="p-2">IP</th></tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.events.data, (e) => {
        _push(`<tr><td class="p-2 whitespace-nowrap">${ssrInterpolate(unref(fmtDateTime)(e.at))}</td><td class="p-2">${ssrInterpolate(e.user ?? e.email)}</td><td class="${ssrRenderClass([tone2[e.outcome], "p-2 font-medium"])}">${ssrInterpolate(e.outcome)}</td><td class="p-2 font-mono">${ssrInterpolate(e.ip)}</td></tr>`);
      });
      _push(`<!--]--></tbody></table>`);
      _push(ssrRenderComponent(_sfc_main$L, {
        links: __props.events.links
      }, null, _parent));
      _push(`</section><section class="card p-5" aria-labelledby="top"><h2 id="top" class="font-serif text-xl">Top suspicious IPs (7 days)</h2><ol class="mt-3 space-y-1 text-sm"><!--[-->`);
      ssrRenderList(__props.topDeniedIps, (t) => {
        _push(`<li class="flex justify-between font-mono"><span>${ssrInterpolate(t.ip_address)}</span><span>${ssrInterpolate(t.n)}</span></li>`);
      });
      _push(`<!--]--></ol></section></div><!--]-->`);
    };
  }
});
const _sfc_setup$w = _sfc_main$w.setup;
_sfc_main$w.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Security/Index.vue");
  return _sfc_setup$w ? _sfc_setup$w(props, ctx) : void 0;
};
const __vite_glob_0_18 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$w
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$v = /* @__PURE__ */ defineComponent({
  __name: "Index",
  __ssrInlineRender: true,
  props: {
    users: {},
    roles: {}
  },
  setup(__props) {
    const props = __props;
    usePage().props.admin.prefix;
    const form = useForm({ name: "", email: "", roles: [] });
    const edits = Object.fromEntries(props.users.map((u) => [u.id, { roles: [...u.roles], active: u.active }]));
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "Users · HRI Admin" }, null, _parent));
      _push(`<h1 class="font-serif text-3xl">Users &amp; roles</h1><form class="card mt-6 grid gap-4 p-5 md:grid-cols-4"><h2 class="font-serif text-xl md:col-span-4">Invite an administrator</h2><div><label for="un" class="field-label">Name</label><input id="un"${ssrRenderAttr("value", unref(form).name)} class="field" required></div><div><label for="ue" class="field-label">Official e-mail</label><input id="ue"${ssrRenderAttr("value", unref(form).email)} type="email" class="field" required>`);
      if (unref(form).errors.email) {
        _push(`<p class="field-error">${ssrInterpolate(unref(form).errors.email)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><fieldset class="md:col-span-2"><legend class="field-label">Roles</legend><div class="flex flex-wrap gap-3 text-sm"><!--[-->`);
      ssrRenderList(__props.roles, (r) => {
        _push(`<label class="flex items-center gap-1"><input${ssrIncludeBooleanAttr(Array.isArray(unref(form).roles) ? ssrLooseContain(unref(form).roles, r) : unref(form).roles) ? " checked" : ""} type="checkbox"${ssrRenderAttr("value", r)} class="accent-ink"> ${ssrInterpolate(r)}</label>`);
      });
      _push(`<!--]--></div></fieldset><div class="md:col-span-4"><button class="btn btn-primary"${ssrIncludeBooleanAttr(unref(form).processing) ? " disabled" : ""}>Create &amp; send set-password e-mail</button></div></form><div class="mt-6 overflow-x-auto border border-rule bg-white"><table class="w-full text-left text-sm"><thead class="bg-paper-deep"><tr><th scope="col" class="p-3">User</th><th scope="col" class="p-3">Roles</th><th scope="col" class="p-3">Security</th><th scope="col" class="p-3">Last sign-in</th><th scope="col" class="p-3"><span class="sr-only">Actions</span></th></tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.users, (u) => {
        _push(`<tr class="align-top"><th scope="row" class="p-3 font-medium">${ssrInterpolate(u.name)}<div class="font-normal text-ink-muted">${ssrInterpolate(u.email)}</div><label class="mt-2 flex items-center gap-1 font-normal"><input${ssrIncludeBooleanAttr(Array.isArray(unref(edits)[u.id].active) ? ssrLooseContain(unref(edits)[u.id].active, null) : unref(edits)[u.id].active) ? " checked" : ""} type="checkbox" class="accent-ink"> Active</label></th><td class="p-3"><div class="flex flex-col gap-1"><!--[-->`);
        ssrRenderList(__props.roles, (r) => {
          _push(`<label class="flex items-center gap-1"><input${ssrIncludeBooleanAttr(Array.isArray(unref(edits)[u.id].roles) ? ssrLooseContain(unref(edits)[u.id].roles, r) : unref(edits)[u.id].roles) ? " checked" : ""} type="checkbox"${ssrRenderAttr("value", r)} class="accent-ink"> ${ssrInterpolate(r)}</label>`);
        });
        _push(`<!--]--></div></td><td class="p-3"><span class="${ssrRenderClass(u.twoFactor ? "text-success" : "text-alert")}">${ssrInterpolate(u.twoFactor ? "2FA enrolled" : "2FA not enrolled")}</span>`);
        if (u.locked) {
          _push(`<div class="font-semibold text-alert">Locked</div>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td><td class="p-3">${ssrInterpolate(unref(fmtDateTime)(u.lastLogin) || "never")}<div class="text-ink-muted">${ssrInterpolate(u.lastIp)}</div></td><td class="space-y-2 p-3"><button type="button" class="btn btn-primary px-3 py-1 text-xs">Save</button>`);
        if (u.locked) {
          _push(`<button type="button" class="block text-xs underline">Unlock</button>`);
        } else {
          _push(`<!---->`);
        }
        if (u.twoFactor) {
          _push(`<button type="button" class="block text-xs text-alert underline">Reset 2FA</button>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td></tr>`);
      });
      _push(`<!--]--></tbody></table></div><!--]-->`);
    };
  }
});
const _sfc_setup$v = _sfc_main$v.setup;
_sfc_main$v.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Admin/Users/Index.vue");
  return _sfc_setup$v ? _sfc_setup$v(props, ctx) : void 0;
};
const __vite_glob_0_19 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$v
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$u = /* @__PURE__ */ defineComponent({
  __name: "Error",
  __ssrInlineRender: true,
  props: {
    status: {}
  },
  setup(__props) {
    const props = __props;
    const text = computed(() => ({
      404: ["Page not found", "The page you are looking for may have moved. Try the search or the sitemap."],
      410: ["Page removed", "This page has been permanently removed."],
      403: ["Access denied", "You do not have permission to view this page."],
      429: ["Too many requests", "Please wait a moment and try again."],
      503: ["Down for maintenance", "The website is being updated and will be back shortly."]
    })[props.status] ?? ["Something went wrong", "An unexpected error occurred. The web team has been notified."]);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<section${ssrRenderAttrs(mergeProps({ class: "relative overflow-hidden bg-ink py-24 text-white" }, _attrs))}>`);
      _push(ssrRenderComponent(_sfc_main$Y, {
        class: "absolute inset-0 h-full w-full text-gold-bright/30",
        depth: 5
      }, null, _parent));
      _push(`<div class="container-hri relative"><p class="eyebrow !text-gold-bright">Error ${ssrInterpolate(__props.status)}</p><h1 class="mt-3 font-serif text-5xl !text-white">${ssrInterpolate(text.value[0])}</h1><p class="mt-4 max-w-xl text-lg text-[#e3e7ef]">${ssrInterpolate(text.value[1])}</p><div class="mt-8 flex flex-wrap gap-3">`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/",
        class: "btn btn-gold"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Go to the homepage`);
          } else {
            return [
              createTextVNode("Go to the homepage")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(ssrRenderComponent(unref(Link), {
        href: "/search",
        class: "btn border border-white/40 text-white"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Search`);
          } else {
            return [
              createTextVNode("Search")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(ssrRenderComponent(unref(Link), {
        href: "/sitemap/",
        class: "btn border border-white/40 text-white"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Sitemap`);
          } else {
            return [
              createTextVNode("Sitemap")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</div></div></section>`);
    };
  }
});
const _sfc_setup$u = _sfc_main$u.setup;
_sfc_main$u.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Error.vue");
  return _sfc_setup$u ? _sfc_setup$u(props, ctx) : void 0;
};
const __vite_glob_0_20 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$u
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$t = /* @__PURE__ */ defineComponent({
  __name: "Breadcrumbs",
  __ssrInlineRender: true,
  props: {
    items: {},
    inverse: { type: Boolean }
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      if (__props.items.length > 1) {
        _push(`<nav${ssrRenderAttrs(mergeProps({
          "aria-label": "Breadcrumb",
          class: "text-sm"
        }, _attrs))}><ol class="flex flex-wrap items-center gap-x-2 gap-y-1"><!--[-->`);
        ssrRenderList(__props.items, (c, i) => {
          _push(`<li class="flex items-center gap-2">`);
          if (i > 0) {
            _push(`<span aria-hidden="true" class="${ssrRenderClass(__props.inverse ? "text-[#c8cfdd]" : "text-ink-muted")}">/</span>`);
          } else {
            _push(`<!---->`);
          }
          if (c.url && i < __props.items.length - 1) {
            _push(ssrRenderComponent(unref(Link), {
              href: c.url,
              class: __props.inverse ? "text-[#e3e7ef] hover:text-white underline-offset-4 hover:underline" : "text-ink-soft hover:text-gold underline-offset-4 hover:underline"
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`${ssrInterpolate(c.label)}`);
                } else {
                  return [
                    createTextVNode(toDisplayString(c.label), 1)
                  ];
                }
              }),
              _: 2
            }, _parent));
          } else {
            _push(`<span${ssrRenderAttr("aria-current", i === __props.items.length - 1 ? "page" : void 0)} class="${ssrRenderClass(__props.inverse ? "text-white" : "text-ink")}">${ssrInterpolate(c.label)}</span>`);
          }
          _push(`</li>`);
        });
        _push(`<!--]--></ol></nav>`);
      } else {
        _push(`<!---->`);
      }
    };
  }
});
const _sfc_setup$t = _sfc_main$t.setup;
_sfc_main$t.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/Breadcrumbs.vue");
  return _sfc_setup$t ? _sfc_setup$t(props, ctx) : void 0;
};
const _sfc_main$s = /* @__PURE__ */ defineComponent({
  __name: "PageHeader",
  __ssrInlineRender: true,
  props: {
    title: {},
    eyebrow: {},
    lead: {},
    crumbs: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<header${ssrRenderAttrs(mergeProps({ class: "relative overflow-hidden bg-ink text-white" }, _attrs))}>`);
      _push(ssrRenderComponent(_sfc_main$Y, {
        class: "absolute inset-x-0 bottom-0 h-full w-full text-gold-bright/40",
        depth: 6,
        height: 320
      }, null, _parent));
      _push(`<div class="container-hri relative py-10 sm:py-14">`);
      if (__props.crumbs) {
        _push(ssrRenderComponent(_sfc_main$t, {
          items: __props.crumbs,
          inverse: "",
          class: "mb-6"
        }, null, _parent));
      } else {
        _push(`<!---->`);
      }
      if (__props.eyebrow) {
        _push(`<p class="eyebrow !text-gold-bright mb-3">${ssrInterpolate(__props.eyebrow)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<h1 id="page-title" class="max-w-4xl font-serif text-3xl leading-tight !text-white sm:text-5xl">${ssrInterpolate(__props.title)}</h1>`);
      if (__props.lead) {
        _push(`<p class="mt-4 max-w-3xl text-lg text-[#e3e7ef]">${ssrInterpolate(__props.lead)}</p>`);
      } else {
        _push(`<!---->`);
      }
      ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
      _push(`</div></header>`);
    };
  }
});
const _sfc_setup$s = _sfc_main$s.setup;
_sfc_main$s.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/PageHeader.vue");
  return _sfc_setup$s ? _sfc_setup$s(props, ctx) : void 0;
};
const _sfc_main$r = /* @__PURE__ */ defineComponent({
  __name: "MediaImage",
  __ssrInlineRender: true,
  props: {
    media: {},
    sizes: { default: "(min-width: 1024px) 50vw, 100vw" },
    priority: { type: Boolean, default: false },
    cover: { type: Boolean, default: false },
    imgClass: { default: "" },
    caption: { type: Boolean, default: false }
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      if (__props.caption && (__props.media.caption || __props.media.credit)) {
        _push(`<figure${ssrRenderAttrs(mergeProps({ class: "m-0" }, _attrs))}><picture>`);
        if (__props.media.avif) {
          _push(`<source type="image/avif"${ssrRenderAttr("srcset", __props.media.avif)}${ssrRenderAttr("sizes", __props.sizes)}>`);
        } else {
          _push(`<!---->`);
        }
        if (__props.media.webp) {
          _push(`<source type="image/webp"${ssrRenderAttr("srcset", __props.media.webp)}${ssrRenderAttr("sizes", __props.sizes)}>`);
        } else {
          _push(`<!---->`);
        }
        _push(`<img${ssrRenderAttr("src", __props.media.src ?? void 0)}${ssrRenderAttr("srcset", __props.media.srcset ?? void 0)}${ssrRenderAttr("sizes", __props.media.srcset ? __props.sizes : void 0)}${ssrRenderAttr("alt", __props.media.alt)}${ssrRenderAttr("width", __props.media.width ?? void 0)}${ssrRenderAttr("height", __props.media.height ?? void 0)}${ssrRenderAttr("loading", __props.priority ? "eager" : "lazy")}${ssrRenderAttr("fetchpriority", __props.priority ? "high" : void 0)} decoding="async" class="${ssrRenderClass(__props.imgClass)}" style="${ssrRenderStyle({ objectPosition: __props.cover ? __props.media.focal : void 0, backgroundColor: __props.media.color ?? void 0 })}"></picture><figcaption class="mt-2 text-sm text-ink-muted">`);
        if (__props.media.caption) {
          _push(`<span>${ssrInterpolate(__props.media.caption)}</span>`);
        } else {
          _push(`<!---->`);
        }
        if (__props.media.credit) {
          _push(`<span class="block text-xs">${ssrInterpolate(__props.media.credit)}</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</figcaption></figure>`);
      } else {
        _push(`<picture${ssrRenderAttrs(_attrs)}>`);
        if (__props.media.avif) {
          _push(`<source type="image/avif"${ssrRenderAttr("srcset", __props.media.avif)}${ssrRenderAttr("sizes", __props.sizes)}>`);
        } else {
          _push(`<!---->`);
        }
        if (__props.media.webp) {
          _push(`<source type="image/webp"${ssrRenderAttr("srcset", __props.media.webp)}${ssrRenderAttr("sizes", __props.sizes)}>`);
        } else {
          _push(`<!---->`);
        }
        _push(`<img${ssrRenderAttr("src", __props.media.src ?? void 0)}${ssrRenderAttr("srcset", __props.media.srcset ?? void 0)}${ssrRenderAttr("sizes", __props.media.srcset ? __props.sizes : void 0)}${ssrRenderAttr("alt", __props.media.alt)}${ssrRenderAttr("width", __props.media.width ?? void 0)}${ssrRenderAttr("height", __props.media.height ?? void 0)}${ssrRenderAttr("loading", __props.priority ? "eager" : "lazy")}${ssrRenderAttr("fetchpriority", __props.priority ? "high" : void 0)} decoding="async" class="${ssrRenderClass(__props.imgClass)}" style="${ssrRenderStyle({ objectPosition: __props.cover ? __props.media.focal : void 0, backgroundColor: __props.media.color ?? void 0 })}"></picture>`);
      }
    };
  }
});
const _sfc_setup$r = _sfc_main$r.setup;
_sfc_main$r.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/MediaImage.vue");
  return _sfc_setup$r ? _sfc_setup$r(props, ctx) : void 0;
};
const _sfc_main$q = /* @__PURE__ */ defineComponent({
  __name: "SmartLink",
  __ssrInlineRender: true,
  props: {
    href: {},
    newTab: { type: Boolean }
  },
  setup(__props) {
    const props = __props;
    const plain = computed(() => isExternal(props.href) || /\.[a-z0-9]{2,5}$/i.test(props.href) || props.href.startsWith("#") || props.href.startsWith("mailto:"));
    return (_ctx, _push, _parent, _attrs) => {
      if (plain.value) {
        _push(`<a${ssrRenderAttrs(mergeProps({
          href: __props.href,
          target: __props.newTab || unref(isExternal)(__props.href) ? "_blank" : void 0,
          rel: unref(isExternal)(__props.href) ? "noopener noreferrer" : void 0
        }, _attrs))}>`);
        ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
        if (__props.newTab || unref(isExternal)(__props.href)) {
          _push(`<span class="sr-only"> (opens in a new tab)</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</a>`);
      } else {
        _push(ssrRenderComponent(unref(Link), mergeProps({ href: __props.href }, _attrs), {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              ssrRenderSlot(_ctx.$slots, "default", {}, null, _push2, _parent2, _scopeId);
            } else {
              return [
                renderSlot(_ctx.$slots, "default")
              ];
            }
          }),
          _: 3
        }, _parent));
      }
    };
  }
});
const _sfc_setup$q = _sfc_main$q.setup;
_sfc_main$q.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/SmartLink.vue");
  return _sfc_setup$q ? _sfc_setup$q(props, ctx) : void 0;
};
const _sfc_main$p = /* @__PURE__ */ defineComponent({
  __name: "ComplianceItem",
  __ssrInlineRender: true,
  props: {
    s: {},
    categories: {}
  },
  setup(__props) {
    const date2 = (d) => d ? new Date(d).toLocaleDateString("en-IN", { day: "numeric", month: "long", year: "numeric" }) : null;
    const compliance = { compliant: "Implemented and internally verified", in_progress: "Implementation in progress", not_verified: "Not yet verified" };
    const certification = { certified: "Certified", assessed: "Formally assessed", assessment_in_progress: "Independent assessment in progress", none: "No formal assessment yet", withdrawn: "Certificate no longer valid" };
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<article${ssrRenderAttrs(mergeProps({ class: "card p-5" }, _attrs))}><div class="flex items-start justify-between gap-4"><div class="min-w-0 [overflow-wrap:anywhere]"><h3 class="font-serif text-xl">${ssrInterpolate(__props.s.name)}`);
      if (__props.s.version) {
        _push(`<span class="text-ink-muted"> — ${ssrInterpolate(__props.s.version)}</span>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</h3>`);
      if (__props.s.issuing_authority) {
        _push(`<p class="text-sm text-ink-muted">${ssrInterpolate(__props.s.issuing_authority)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div>`);
      if (__props.s.badge) {
        _push(ssrRenderComponent(_sfc_main$r, {
          media: __props.s.badge,
          "img-class": "h-16 w-auto shrink-0",
          sizes: "64px"
        }, null, _parent));
      } else {
        _push(`<!---->`);
      }
      _push(`</div>`);
      if (__props.s.description) {
        _push(`<p class="mt-3">${ssrInterpolate(__props.s.description)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<dl class="mt-4 grid gap-x-6 gap-y-2 text-sm sm:grid-cols-2 [&amp;&gt;*]:min-w-0 [overflow-wrap:anywhere]"><div><dt class="font-semibold">Implementation</dt><dd>${ssrInterpolate(compliance[__props.s.compliance_status])}`);
      if (__props.s.last_verified_on && __props.s.compliance_status === "compliant") {
        _push(`<!--[--> (last verified ${ssrInterpolate(date2(__props.s.last_verified_on))})<!--]-->`);
      } else {
        _push(`<!---->`);
      }
      _push(`</dd></div><div><dt class="font-semibold">Independent assessment</dt><dd>${ssrInterpolate(__props.s.expired ? "Certificate expired" : certification[__props.s.certification_status])}</dd></div>`);
      if (__props.s.certifying_body && __props.s.certification_status !== "none") {
        _push(`<div><dt class="font-semibold">${ssrInterpolate(__props.s.certification_status === "certified" ? "Certified by" : "Assessed by")}</dt><dd>${ssrInterpolate(__props.s.certifying_body)}</dd></div>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.s.certificate_reference) {
        _push(`<div><dt class="font-semibold">Certificate reference</dt><dd>${ssrInterpolate(__props.s.certificate_reference)}</dd></div>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.s.certified_on) {
        _push(`<div><dt class="font-semibold">Validity</dt><dd>${ssrInterpolate(date2(__props.s.certified_on))}`);
        if (__props.s.expires_on) {
          _push(`<!--[--> to ${ssrInterpolate(date2(__props.s.expires_on))}<!--]-->`);
        } else {
          _push(`<!---->`);
        }
        _push(`</dd></div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div><dt class="font-semibold">Category</dt><dd>${ssrInterpolate(__props.categories[__props.s.category] ?? __props.s.category)}</dd></div></dl>`);
      if (__props.s.certificate_url || __props.s.verification_url || __props.s.details_url) {
        _push(`<ul class="mt-4 flex flex-wrap gap-x-5 gap-y-1 text-sm">`);
        if (__props.s.certificate_url) {
          _push(`<li><a${ssrRenderAttr("href", __props.s.certificate_url)} class="link">View certificate <span class="text-ink-muted">(PDF)</span></a></li>`);
        } else {
          _push(`<!---->`);
        }
        if (__props.s.verification_url) {
          _push(`<li>`);
          _push(ssrRenderComponent(_sfc_main$q, {
            href: __props.s.verification_url,
            "new-tab": "",
            class: "link"
          }, {
            default: withCtx((_, _push2, _parent2, _scopeId) => {
              if (_push2) {
                _push2(`Verify with the issuing body`);
              } else {
                return [
                  createTextVNode("Verify with the issuing body")
                ];
              }
            }),
            _: 1
          }, _parent));
          _push(`</li>`);
        } else {
          _push(`<!---->`);
        }
        if (__props.s.details_url) {
          _push(`<li>`);
          _push(ssrRenderComponent(_sfc_main$q, {
            href: __props.s.details_url,
            class: "link"
          }, {
            default: withCtx((_, _push2, _parent2, _scopeId) => {
              if (_push2) {
                _push2(`More information`);
              } else {
                return [
                  createTextVNode("More information")
                ];
              }
            }),
            _: 1
          }, _parent));
          _push(`</li>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</ul>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</article>`);
    };
  }
});
const _sfc_setup$p = _sfc_main$p.setup;
_sfc_main$p.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/ComplianceItem.vue");
  return _sfc_setup$p ? _sfc_setup$p(props, ctx) : void 0;
};
const _sfc_main$o = /* @__PURE__ */ defineComponent({
  __name: "Compliance",
  __ssrInlineRender: true,
  props: {
    groups: {},
    categories: {},
    policies: {},
    seo: {}
  },
  setup(__props) {
    const props = __props;
    const sections = [
      { key: "certified", title: "Certifications", intro: "Certificates issued to HRI by the authorised body." },
      { key: "assessed", title: "Formal independent assessments", intro: "Assessments completed by an authorised, independent agency." },
      { key: "compliant", title: "Compliant with", intro: "Standards whose applicable requirements HRI has implemented and verified internally. These are self-declarations, not certifications." },
      { key: "in_progress", title: "Assessment in progress", intro: "An independent assessment has started but is not complete." },
      { key: "other", title: "Other applicable standards", intro: "Standards that apply to this website and are being implemented or have not yet been fully verified." }
    ];
    const visible = sections.filter((s) => props.groups[s.key]?.length);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: "Website standards and compliance",
        eyebrow: "About this website",
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri grid gap-10 py-10 lg:grid-cols-12"><div class="lg:col-span-8"><div class="prose-hri"><p>The Harish-Chandra Research Institute website is built and maintained to Government of India website guidelines and to international standards for accessibility, security and privacy. This page lists each standard that applies to the website and its current status.</p><p>We distinguish carefully between two kinds of statement:</p><ul><li><strong>Compliant with</strong>: HRI has implemented the standard&#39;s applicable requirements and checked them itself.</li><li><strong>Certified</strong> or <strong>formally assessed</strong>: an authorised, independent body has examined the website and issued a certificate or assessment.</li></ul><p>We do not display any certification mark unless the issuing body has authorised its use.</p></div><!--[-->`);
      ssrRenderList(unref(visible), (sec) => {
        _push(`<section class="mt-10"${ssrRenderAttr("aria-labelledby", `g-${sec.key}`)}><h2${ssrRenderAttr("id", `g-${sec.key}`)} class="font-serif text-2xl">${ssrInterpolate(sec.title)}</h2><p class="mt-1 text-ink-muted">${ssrInterpolate(sec.intro)}</p><div class="mt-4 grid gap-4"><!--[-->`);
        ssrRenderList(__props.groups[sec.key], (s) => {
          _push(ssrRenderComponent(_sfc_main$p, {
            key: s.key,
            s,
            categories: __props.categories
          }, null, _parent));
        });
        _push(`<!--]--></div></section>`);
      });
      _push(`<!--]-->`);
      if (!unref(visible).length) {
        _push(`<p class="mt-8 text-ink-muted">The standards register is being prepared.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><aside class="lg:col-span-4" aria-labelledby="pol"><div class="card p-5 lg:sticky lg:top-28"><h2 id="pol" class="font-serif text-xl">Policies and statements</h2><ul class="mt-3 space-y-2"><!--[-->`);
      ssrRenderList(__props.policies, (l) => {
        _push(`<li>`);
        _push(ssrRenderComponent(unref(Link), {
          href: l.url,
          class: "link"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(l.label)}`);
            } else {
              return [
                createTextVNode(toDisplayString(l.label), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</li>`);
      });
      _push(`<!--]--></ul><p class="mt-4 text-sm text-ink-muted">Found an accessibility barrier or a security problem? Please tell us through the `);
      _push(ssrRenderComponent(unref(Link), {
        href: "/hrifeedback-helpdesk/",
        class: "link"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`feedback and help desk`);
          } else {
            return [
              createTextVNode("feedback and help desk")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`.</p></div></aside></div><!--]-->`);
    };
  }
});
const _sfc_setup$o = _sfc_main$o.setup;
_sfc_main$o.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Compliance.vue");
  return _sfc_setup$o ? _sfc_setup$o(props, ctx) : void 0;
};
const __vite_glob_0_21 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$o
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$n = /* @__PURE__ */ defineComponent({
  __name: "Directory",
  __ssrInlineRender: true,
  props: {
    people: {},
    q: {},
    seo: {}
  },
  setup(__props) {
    const props = __props;
    const term = ref(props.q);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: "Telephone Directory",
        eyebrow: "Contact",
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri py-10"><form role="search" class="mb-6 flex max-w-lg items-end gap-2"><div class="grow"><label for="dq" class="field-label">Name</label><input id="dq"${ssrRenderAttr("value", term.value)} type="search" class="field"></div><button class="btn btn-primary" type="submit">Search</button></form><div class="overflow-x-auto border border-rule bg-white"><table class="w-full text-left text-sm"><caption class="sr-only">Office telephone numbers</caption><thead class="bg-paper-deep"><tr><th scope="col" class="p-3">Name</th><th scope="col" class="p-3">Office</th><th scope="col" class="p-3">Telephone</th></tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.people, (p, i) => {
        _push(`<tr><th scope="row" class="p-3 font-medium">${ssrInterpolate(p.name)}</th><td class="p-3">${ssrInterpolate(p.room)}</td><td class="p-3">${ssrInterpolate(p.phone)}`);
        if (p.phone2) {
          _push(`<!--[-->, ${ssrInterpolate(p.phone2)}<!--]-->`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td></tr>`);
      });
      _push(`<!--]--></tbody></table></div></div><!--]-->`);
    };
  }
});
const _sfc_setup$n = _sfc_main$n.setup;
_sfc_main$n.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Directory.vue");
  return _sfc_setup$n ? _sfc_setup$n(props, ctx) : void 0;
};
const __vite_glob_0_22 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$n
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$m = /* @__PURE__ */ defineComponent({
  __name: "Index",
  __ssrInlineRender: true,
  props: {
    galleries: {},
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: "Photo galleries",
        eyebrow: "Institute",
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri py-10"><ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"><!--[-->`);
      ssrRenderList(__props.galleries, (g) => {
        _push(`<li class="card group relative overflow-hidden">`);
        if (g.cover) {
          _push(ssrRenderComponent(_sfc_main$r, {
            media: { ...g.cover, alt: "" },
            cover: "",
            sizes: "(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw",
            "img-class": "aspect-[4/3] w-full object-cover"
          }, null, _parent));
        } else {
          _push(`<!---->`);
        }
        _push(`<div class="p-4"><h2 class="font-serif text-xl">`);
        _push(ssrRenderComponent(unref(Link), {
          href: g.url,
          class: "after:absolute after:inset-0 group-hover:underline decoration-gold underline-offset-4"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(g.title)}`);
            } else {
              return [
                createTextVNode(toDisplayString(g.title), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</h2><p class="text-sm text-ink-muted">${ssrInterpolate(g.count)} photographs</p></div></li>`);
      });
      _push(`<!--]--></ul>`);
      if (!__props.galleries.length) {
        _push(`<p class="text-ink-muted">No galleries yet.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><!--]-->`);
    };
  }
});
const _sfc_setup$m = _sfc_main$m.setup;
_sfc_main$m.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Gallery/Index.vue");
  return _sfc_setup$m ? _sfc_setup$m(props, ctx) : void 0;
};
const __vite_glob_0_23 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$m
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$l = /* @__PURE__ */ defineComponent({
  __name: "Show",
  __ssrInlineRender: true,
  props: {
    gallery: {},
    seo: {}
  },
  setup(__props) {
    const props = __props;
    ref();
    const at = ref(0);
    const current = computed(() => props.gallery.items[at.value]);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: __props.gallery.title,
        eyebrow: "Gallery",
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri py-10">`);
      if (__props.gallery.description) {
        _push(`<div class="prose-hri mb-8 max-w-3xl">${__props.gallery.description ?? ""}</div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<ul class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4"><!--[-->`);
      ssrRenderList(__props.gallery.items, (m, i) => {
        _push(`<li><button type="button" class="block w-full text-left focus-visible:outline-offset-4"${ssrRenderAttr("aria-label", `Enlarge: ${m.alt || m.caption || `photo ${i + 1}`}`)}>`);
        _push(ssrRenderComponent(_sfc_main$r, {
          media: m,
          cover: "",
          sizes: "(min-width: 1024px) 25vw, (min-width: 768px) 33vw, 50vw",
          "img-class": "aspect-[4/3] w-full object-cover"
        }, null, _parent));
        _push(`</button>`);
        if (m.caption) {
          _push(`<p class="mt-1 text-sm text-ink-muted">${ssrInterpolate(m.caption)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</li>`);
      });
      _push(`<!--]--></ul></div><dialog class="m-auto max-w-[96vw] bg-ink p-0 text-white backdrop:bg-black/80"${ssrRenderAttr("aria-label", `${__props.gallery.title}: photo ${at.value + 1} of ${__props.gallery.items.length}`)}>`);
      if (current.value) {
        _push(`<div class="p-3">`);
        _push(ssrRenderComponent(_sfc_main$r, {
          media: current.value,
          sizes: "96vw",
          "img-class": "max-h-[78vh] w-auto"
        }, null, _parent));
        _push(`<p class="mt-2 text-sm">${ssrInterpolate(current.value.caption)} `);
        if (current.value.credit) {
          _push(`<span class="block text-xs text-[#c8cfdd]">${ssrInterpolate(current.value.credit)}</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</p><div class="mt-2 flex items-center gap-2 text-sm"><button type="button" class="border border-white/40 px-3 py-1">← Previous</button><span>${ssrInterpolate(at.value + 1)} / ${ssrInterpolate(__props.gallery.items.length)}</span><button type="button" class="border border-white/40 px-3 py-1">Next →</button><form method="dialog" class="ml-auto"><button class="border border-white/40 px-3 py-1">Close</button></form></div></div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</dialog><!--]-->`);
    };
  }
});
const _sfc_setup$l = _sfc_main$l.setup;
_sfc_main$l.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Gallery/Show.vue");
  return _sfc_setup$l ? _sfc_setup$l(props, ctx) : void 0;
};
const __vite_glob_0_24 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$l
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$k = /* @__PURE__ */ defineComponent({
  __name: "TalkItem",
  __ssrInlineRender: true,
  props: {
    talk: {},
    headingLevel: {}
  },
  setup(__props) {
    const props = __props;
    const d = dayParts(props.talk.date);
    const labels = { seminar: "Seminar", colloquium: "Colloquium", "foundation-day": "Foundation Day Lecture", triveni: "Triveni Lecture", mehta: "Mehta Lecture", "harish-chandra": "Harish-Chandra Lecture" };
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<article${ssrRenderAttrs(mergeProps({ class: "flex gap-5 py-5" }, _attrs))}>`);
      if (unref(d)) {
        _push(`<div class="w-16 shrink-0 border-t-2 border-gold pt-2 text-center" aria-hidden="true"><div class="font-serif text-3xl leading-none text-ink">${ssrInterpolate(unref(d).day)}</div><div class="mt-1 text-xs font-semibold uppercase tracking-wider text-ink-muted">${ssrInterpolate(unref(d).month)} · ${ssrInterpolate(unref(d).weekday)}</div></div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="min-w-0 grow"><p class="eyebrow">${ssrInterpolate(labels[__props.talk.category] ?? __props.talk.category)}`);
      if (__props.talk.discipline) {
        _push(`<!--[--> · ${ssrInterpolate(__props.talk.discipline)}<!--]-->`);
      } else {
        _push(`<!---->`);
      }
      _push(`</p>`);
      ssrRenderVNode(_push, createVNode(resolveDynamicComponent(__props.headingLevel ?? "h3"), { class: "mt-1 font-serif text-xl leading-snug" }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`${ssrInterpolate(__props.talk.title)}`);
          } else {
            return [
              createTextVNode(toDisplayString(__props.talk.title), 1)
            ];
          }
        }),
        _: 1
      }), _parent);
      _push(`<p class="mt-1 text-ink-soft"><span class="font-medium text-ink">${ssrInterpolate(__props.talk.speaker)}</span>`);
      if (__props.talk.affiliation) {
        _push(`<!--[-->, ${ssrInterpolate(__props.talk.affiliation)}<!--]-->`);
      } else {
        _push(`<!---->`);
      }
      _push(`</p><p class="mt-1 text-sm text-ink-muted"><time${ssrRenderAttr("datetime", __props.talk.date ?? void 0)}>${ssrInterpolate(__props.talk.date)}</time>`);
      if (__props.talk.time) {
        _push(`<!--[--> · ${ssrInterpolate(__props.talk.time)}<!--]-->`);
      } else {
        _push(`<!---->`);
      }
      if (__props.talk.venue) {
        _push(`<!--[--> · ${ssrInterpolate(__props.talk.venue)}<!--]-->`);
      } else {
        _push(`<!---->`);
      }
      _push(`</p>`);
      if (__props.talk.abstract) {
        _push(`<details class="mt-2"><summary class="cursor-pointer text-sm font-medium text-gold">Abstract</summary><div class="prose-hri mt-2 !text-base">${__props.talk.abstract ?? ""}</div></details>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div>`);
      if (__props.talk.image) {
        _push(ssrRenderComponent(_sfc_main$r, {
          media: __props.talk.image,
          sizes: "96px",
          cover: "",
          "img-class": "hidden h-28 w-24 shrink-0 object-cover sm:block"
        }, null, _parent));
      } else {
        _push(`<!---->`);
      }
      _push(`</article>`);
    };
  }
});
const _sfc_setup$k = _sfc_main$k.setup;
_sfc_main$k.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/TalkItem.vue");
  return _sfc_setup$k ? _sfc_setup$k(props, ctx) : void 0;
};
const _sfc_main$j = /* @__PURE__ */ defineComponent({
  __name: "SectionRenderer",
  __ssrInlineRender: true,
  props: {
    sections: {},
    narrow: { type: Boolean }
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      ssrRenderList(__props.sections, (s) => {
        _push(`<!--[-->`);
        if (s.type === "hero") {
          _push(`<section class="relative -mx-[clamp(1rem,3vw,2rem)] mb-12 overflow-hidden bg-ink px-[clamp(1rem,3vw,2rem)] py-16 text-white">`);
          if (s.data.image_media) {
            _push(ssrRenderComponent(_sfc_main$r, {
              media: s.data.image_media,
              priority: "",
              cover: "",
              sizes: "100vw",
              "img-class": "absolute inset-0 h-full w-full object-cover opacity-35",
              class: "contents"
            }, null, _parent));
          } else {
            _push(ssrRenderComponent(_sfc_main$Y, { class: "absolute inset-0 h-full w-full text-gold-bright/40" }, null, _parent));
          }
          _push(`<div class="relative max-w-3xl">`);
          if (s.data.eyebrow) {
            _push(`<p class="eyebrow !text-gold-bright">${ssrInterpolate(s.data.eyebrow)}</p>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<h2 class="mt-3 font-serif text-4xl !text-white">${ssrInterpolate(s.data.heading)}</h2>`);
          if (s.data.body) {
            _push(`<p class="mt-4 text-lg text-[#e3e7ef]">${ssrInterpolate(s.data.body)}</p>`);
          } else {
            _push(`<!---->`);
          }
          if (s.data.cta_url) {
            _push(ssrRenderComponent(_sfc_main$q, {
              href: s.data.cta_url,
              class: "btn btn-gold mt-6"
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`${ssrInterpolate(s.data.cta_label || "Learn more")}`);
                } else {
                  return [
                    createTextVNode(toDisplayString(s.data.cta_label || "Learn more"), 1)
                  ];
                }
              }),
              _: 2
            }, _parent));
          } else {
            _push(`<!---->`);
          }
          _push(`</div></section>`);
        } else if (s.type === "rich_text" || s.type === "legacy_html") {
          _push(`<section class="mb-10"${ssrRenderAttr("aria-labelledby", s.data.heading ? `h-${s.id}` : void 0)}>`);
          if (s.data.heading) {
            _push(`<h2${ssrRenderAttr("id", `h-${s.id}`)} class="mb-4 font-serif text-2xl">${ssrInterpolate(s.data.heading)}</h2>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<div class="prose-hri">${s.data.html ?? ""}</div></section>`);
        } else if (s.type === "callout") {
          _push(`<aside role="note" class="${ssrRenderClass([{ "border-gold bg-paper-deep": s.data.tone === "info", "border-alert bg-[#fbeeec]": s.data.tone === "important", "border-success bg-[#edf5ee]": s.data.tone === "success" }, "mb-10 border-l-4 p-5"])}">`);
          if (s.data.heading) {
            _push(`<h2 class="font-serif text-lg">${ssrInterpolate(s.data.heading)}</h2>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<div class="prose-hri !text-base">${s.data.html ?? ""}</div></aside>`);
        } else if (s.type === "cards") {
          _push(`<section class="mb-14"${ssrRenderAttr("aria-labelledby", `h-${s.id}`)}>`);
          if (s.data.heading) {
            _push(`<h2${ssrRenderAttr("id", `h-${s.id}`)} class="font-serif text-3xl">${ssrInterpolate(s.data.heading)}</h2>`);
          } else {
            _push(`<!---->`);
          }
          if (s.data.intro) {
            _push(`<p class="mt-2 max-w-3xl text-lg text-ink-soft">${ssrInterpolate(s.data.intro)}</p>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<ul class="${ssrRenderClass([__props.narrow ? "" : s.data.items?.length % 4 === 0 ? "lg:grid-cols-4" : "lg:grid-cols-3", "mt-6 grid gap-px border border-rule bg-rule sm:grid-cols-2"])}"><!--[-->`);
          ssrRenderList(s.data.items, (c, i) => {
            _push(`<li class="group relative bg-white p-6 transition-colors hover:bg-paper">`);
            if (c.image_media) {
              _push(ssrRenderComponent(_sfc_main$r, {
                media: { ...c.image_media, alt: c.url ? "" : c.image_media.alt },
                cover: "",
                sizes: "(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 100vw",
                "img-class": "-mx-6 -mt-6 mb-4 aspect-[16/9] w-[calc(100%+3rem)] max-w-none object-cover"
              }, null, _parent));
            } else {
              _push(`<!---->`);
            }
            if (c.symbol) {
              _push(`<span class="math-symbol text-3xl text-gold" aria-hidden="true">${ssrInterpolate(c.symbol)}</span>`);
            } else {
              _push(`<!---->`);
            }
            _push(`<h3 class="mt-2 font-serif text-xl">`);
            if (c.url) {
              _push(ssrRenderComponent(_sfc_main$q, {
                href: c.url,
                class: "after:absolute after:inset-0 group-hover:underline decoration-gold underline-offset-4"
              }, {
                default: withCtx((_, _push2, _parent2, _scopeId) => {
                  if (_push2) {
                    _push2(`${ssrInterpolate(c.title)}`);
                  } else {
                    return [
                      createTextVNode(toDisplayString(c.title), 1)
                    ];
                  }
                }),
                _: 2
              }, _parent));
            } else {
              _push(`<!--[-->${ssrInterpolate(c.title)}<!--]-->`);
            }
            _push(`</h3>`);
            if (c.body) {
              _push(`<p class="mt-2 text-ink-soft">${ssrInterpolate(c.body)}</p>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</li>`);
          });
          _push(`<!--]--></ul></section>`);
        } else if (s.type === "link_list") {
          _push(`<section class="mb-10"${ssrRenderAttr("aria-labelledby", `h-${s.id}`)}>`);
          if (s.data.heading) {
            _push(`<h2${ssrRenderAttr("id", `h-${s.id}`)} class="mb-3 font-serif text-2xl">${ssrInterpolate(s.data.heading)}</h2>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<ul class="divide-y divide-rule border-y border-rule"><!--[-->`);
          ssrRenderList(s.data.items, (l, i) => {
            _push(`<li class="flex flex-wrap items-baseline justify-between gap-2 py-3">`);
            _push(ssrRenderComponent(_sfc_main$q, {
              href: l.url,
              class: "link font-medium"
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`${ssrInterpolate(l.label)}`);
                } else {
                  return [
                    createTextVNode(toDisplayString(l.label), 1)
                  ];
                }
              }),
              _: 2
            }, _parent));
            if (l.note) {
              _push(`<span class="text-sm text-ink-muted">${ssrInterpolate(l.note)}</span>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</li>`);
          });
          _push(`<!--]--></ul></section>`);
        } else if (s.type === "image" && s.data.src_media) {
          _push(`<div class="mb-10">`);
          _push(ssrRenderComponent(_sfc_main$r, {
            media: s.data.src_media,
            caption: "",
            sizes: __props.narrow ? "(min-width: 1024px) 720px, 100vw" : "(min-width: 1280px) 1200px, 100vw",
            "img-class": "w-full border border-rule"
          }, null, _parent));
          _push(`</div>`);
        } else if (s.type === "gallery") {
          _push(`<section class="mb-10"${ssrRenderAttr("aria-labelledby", `h-${s.id}`)}>`);
          if (s.data.heading) {
            _push(`<h2${ssrRenderAttr("id", `h-${s.id}`)} class="mb-4 font-serif text-2xl">${ssrInterpolate(s.data.heading)}</h2>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<ul class="grid grid-cols-2 gap-3 md:grid-cols-3"><!--[-->`);
          ssrRenderList(s.data.items, (g, i) => {
            _push(`<li>`);
            _push(ssrRenderComponent(_sfc_main$r, {
              media: g,
              caption: "",
              cover: "",
              sizes: "(min-width: 768px) 33vw, 50vw",
              "img-class": "aspect-[4/3] w-full object-cover"
            }, null, _parent));
            _push(`</li>`);
          });
          _push(`<!--]--></ul></section>`);
        } else if (s.type === "stats") {
          _push(`<section class="mb-12"><dl class="grid grid-cols-2 gap-px border border-rule bg-rule md:grid-cols-4"><!--[-->`);
          ssrRenderList(s.data.items, (st, i) => {
            _push(`<div class="bg-white p-6"><dt class="text-sm text-ink-muted">${ssrInterpolate(st.label)}</dt><dd class="font-serif text-4xl text-ink">${ssrInterpolate(st.value)}</dd></div>`);
          });
          _push(`<!--]--></dl></section>`);
        } else if (s.type === "quote") {
          _push(`<figure class="mb-12 border-l-2 border-gold pl-6"><blockquote class="font-serif text-2xl italic leading-snug text-ink">${ssrInterpolate(s.data.text)}</blockquote>`);
          if (s.data.attribution) {
            _push(`<figcaption class="mt-3 text-ink-muted">— ${ssrInterpolate(s.data.attribution)}</figcaption>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</figure>`);
        } else if (s.type === "latest_news") {
          _push(`<section class="mb-12"${ssrRenderAttr("aria-labelledby", `h-${s.id}`)}><h2${ssrRenderAttr("id", `h-${s.id}`)} class="mb-4 font-serif text-2xl">${ssrInterpolate(s.data.heading || "Latest news")}</h2><ul class="divide-y divide-rule border-y border-rule"><!--[-->`);
          ssrRenderList(s.items ?? [], (n, i) => {
            _push(`<li class="py-4"><p class="text-sm text-ink-muted"><time${ssrRenderAttr("datetime", n.date)}>${ssrInterpolate(unref(fmtDate)(n.date))}</time></p>`);
            _push(ssrRenderComponent(_sfc_main$q, {
              href: n.url,
              class: "link font-serif text-lg"
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`${ssrInterpolate(n.title)}`);
                } else {
                  return [
                    createTextVNode(toDisplayString(n.title), 1)
                  ];
                }
              }),
              _: 2
            }, _parent));
            _push(`</li>`);
          });
          _push(`<!--]--></ul></section>`);
        } else if (s.type === "upcoming_talks") {
          _push(`<section class="mb-12"${ssrRenderAttr("aria-labelledby", `h-${s.id}`)}><h2${ssrRenderAttr("id", `h-${s.id}`)} class="font-serif text-2xl">${ssrInterpolate(s.data.heading || "Upcoming seminars & colloquia")}</h2>`);
          if (s.items?.length) {
            _push(`<div class="divide-y divide-rule"><!--[-->`);
            ssrRenderList(s.items, (t) => {
              _push(ssrRenderComponent(_sfc_main$k, {
                key: t.id,
                talk: t
              }, null, _parent));
            });
            _push(`<!--]--></div>`);
          } else {
            _push(`<p class="mt-3 text-ink-muted">No talks are scheduled at the moment. `);
            _push(ssrRenderComponent(unref(Link), {
              href: "/seminars/?when=past",
              class: "link"
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`See past talks`);
                } else {
                  return [
                    createTextVNode("See past talks")
                  ];
                }
              }),
              _: 2
            }, _parent));
            _push(`.</p>`);
          }
          _push(`</section>`);
        } else if (s.type === "upcoming_meetings") {
          _push(`<section class="mb-12"${ssrRenderAttr("aria-labelledby", `h-${s.id}`)}><h2${ssrRenderAttr("id", `h-${s.id}`)} class="mb-4 font-serif text-2xl">${ssrInterpolate(s.data.heading || "Conferences & workshops")}</h2><ul class="divide-y divide-rule border-y border-rule"><!--[-->`);
          ssrRenderList(s.items ?? [], (m) => {
            _push(`<li class="py-4"><p class="text-sm text-ink-muted">${ssrInterpolate(unref(fmtDate)(m.start))}`);
            if (m.end && m.end !== m.start) {
              _push(`<!--[--> – ${ssrInterpolate(unref(fmtDate)(m.end))}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            _push(`</p>`);
            if (m.url) {
              _push(ssrRenderComponent(_sfc_main$q, {
                href: m.url,
                class: "link font-serif text-lg"
              }, {
                default: withCtx((_, _push2, _parent2, _scopeId) => {
                  if (_push2) {
                    _push2(`${ssrInterpolate(m.name)}`);
                  } else {
                    return [
                      createTextVNode(toDisplayString(m.name), 1)
                    ];
                  }
                }),
                _: 2
              }, _parent));
            } else {
              _push(`<span class="font-serif text-lg">${ssrInterpolate(m.name)}</span>`);
            }
            _push(`</li>`);
          });
          _push(`<!--]--></ul></section>`);
        } else if (s.type === "people_list") {
          _push(`<section class="mb-12"><ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"><!--[-->`);
          ssrRenderList(s.items ?? [], (p) => {
            _push(`<li class="card p-4">`);
            _push(ssrRenderComponent(unref(Link), {
              href: p.url,
              class: "link font-serif text-lg"
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`${ssrInterpolate(p.name)}`);
                } else {
                  return [
                    createTextVNode(toDisplayString(p.name), 1)
                  ];
                }
              }),
              _: 2
            }, _parent));
            _push(`<p class="text-sm text-ink-muted">${ssrInterpolate(p.designation)}</p></li>`);
          });
          _push(`<!--]--></ul></section>`);
        } else if (s.type === "documents") {
          _push(`<section class="mb-12"${ssrRenderAttr("aria-labelledby", `h-${s.id}`)}>`);
          if (s.data.heading) {
            _push(`<h2${ssrRenderAttr("id", `h-${s.id}`)} class="mb-3 font-serif text-2xl">${ssrInterpolate(s.data.heading)}</h2>`);
          } else {
            _push(`<!---->`);
          }
          _push(`<ul class="divide-y divide-rule border-y border-rule"><!--[-->`);
          ssrRenderList(s.items ?? [], (d, i) => {
            _push(`<li class="flex items-baseline justify-between gap-4 py-3"><a${ssrRenderAttr("href", d.url)} class="link">${ssrInterpolate(d.title)}</a><span class="shrink-0 text-sm text-ink-muted">${ssrInterpolate(d.mime.includes("pdf") ? "PDF" : "File")}, ${ssrInterpolate(unref(fileSize)(d.size))}</span></li>`);
          });
          _push(`<!--]--></ul></section>`);
        } else {
          _push(`<!---->`);
        }
        _push(`<!--]-->`);
      });
      _push(`<!--]-->`);
    };
  }
});
const _sfc_setup$j = _sfc_main$j.setup;
_sfc_main$j.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/SectionRenderer.vue");
  return _sfc_setup$j ? _sfc_setup$j(props, ctx) : void 0;
};
const _sfc_main$i = /* @__PURE__ */ defineComponent({
  __name: "Home",
  __ssrInlineRender: true,
  props: {
    sections: {},
    talks: {},
    meetings: {},
    news: {}
  },
  setup(__props) {
    const props = __props;
    const hero = computed(() => props.sections?.find((s) => s.type === "hero"));
    const rest = computed(() => (props.sections ?? []).filter((s) => s.type !== "hero"));
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[--><section class="relative overflow-hidden bg-ink text-white" aria-labelledby="hero-title">`);
      _push(ssrRenderComponent(_sfc_main$Y, {
        class: "absolute inset-x-0 bottom-0 h-[115%] w-full text-gold-bright/70",
        depth: 6
      }, null, _parent));
      _push(`<div class="absolute inset-0 bg-gradient-to-r from-ink/95 via-ink/70 to-ink/10" aria-hidden="true"></div><div class="container-hri relative grid gap-10 py-20 sm:py-28 lg:grid-cols-12"><div class="lg:col-span-8"><p class="eyebrow !text-gold-bright">${ssrInterpolate(hero.value?.data.eyebrow ?? "Prayagraj · Department of Atomic Energy")}</p><h1 id="hero-title" class="mt-5 font-serif text-[length:var(--text-display)] leading-[1.05] font-medium !text-white">${ssrInterpolate(hero.value?.data.heading ?? "Fundamental research in mathematics and theoretical physics")}</h1>`);
      if (hero.value?.data.body) {
        _push(`<p class="mt-6 max-w-2xl text-lg leading-relaxed text-[#e3e7ef]">${ssrInterpolate(hero.value.data.body)}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="mt-8 flex flex-wrap gap-3">`);
      _push(ssrRenderComponent(_sfc_main$q, {
        href: hero.value?.data.cta_url ?? "/academics/physics/research/",
        class: "btn btn-gold"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`${ssrInterpolate(hero.value?.data.cta_label ?? "Explore our research")}`);
          } else {
            return [
              createTextVNode(toDisplayString(hero.value?.data.cta_label ?? "Explore our research"), 1)
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(ssrRenderComponent(unref(Link), {
        href: "/about/history/",
        class: "btn border border-white/40 text-white hover:bg-white/10"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`About HRI`);
          } else {
            return [
              createTextVNode("About HRI")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</div></div><aside class="self-end lg:col-span-4" aria-label="Institute at a glance"><dl class="grid grid-cols-2 gap-px border border-white/15 bg-white/15 text-center"><div class="bg-ink/80 p-4"><dt class="text-xs uppercase tracking-wider text-[#c8cfdd]">Disciplines</dt><dd class="font-serif text-xl leading-9">Maths · Physics</dd></div><div class="bg-ink/80 p-4"><dt class="text-xs uppercase tracking-wider text-[#c8cfdd]">Degrees with</dt><dd class="font-serif text-xl leading-9">HBNI</dd></div></dl></aside></div></section><div class="container-hri"><div class="grid gap-14 py-16 lg:grid-cols-12"><section class="lg:col-span-7" aria-labelledby="talks-h"><div class="flex items-end justify-between border-b border-ink pb-3"><h2 id="talks-h" class="font-serif text-3xl">Seminars &amp; colloquia</h2>`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/talks/",
        class: "link text-sm font-medium"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`All talks`);
          } else {
            return [
              createTextVNode("All talks")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</div>`);
      if (__props.talks.length) {
        _push(`<div class="divide-y divide-rule"><!--[-->`);
        ssrRenderList(__props.talks, (t) => {
          _push(ssrRenderComponent(_sfc_main$k, {
            key: t.id,
            talk: t
          }, null, _parent));
        });
        _push(`<!--]--></div>`);
      } else {
        _push(`<p class="py-6 text-ink-muted">No talks are scheduled this week. `);
        _push(ssrRenderComponent(unref(Link), {
          href: "/seminars/?when=past",
          class: "link"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`Browse past seminars`);
            } else {
              return [
                createTextVNode("Browse past seminars")
              ];
            }
          }),
          _: 1
        }, _parent));
        _push(`.</p>`);
      }
      _push(`</section><section class="lg:col-span-5" aria-labelledby="news-h"><div class="flex items-end justify-between border-b border-ink pb-3"><h2 id="news-h" class="font-serif text-3xl">News &amp; announcements</h2>`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/news/",
        class: "link text-sm font-medium"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`All news`);
          } else {
            return [
              createTextVNode("All news")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</div><ul class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.news, (n, i) => {
        _push(`<li class="py-4"><p class="flex items-center gap-2 text-sm text-ink-muted"><time${ssrRenderAttr("datetime", n.date ?? void 0)}>${ssrInterpolate(unref(fmtDate)(n.date))}</time>`);
        if (n.isNew) {
          _push(`<span class="bg-gold-bright px-1.5 py-0.5 text-[0.7rem] font-bold uppercase tracking-wide text-indigo-900">New</span>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</p>`);
        _push(ssrRenderComponent(_sfc_main$q, {
          href: n.url,
          class: "link mt-1 block font-serif text-lg leading-snug"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(n.title)}`);
            } else {
              return [
                createTextVNode(toDisplayString(n.title), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</li>`);
      });
      _push(`<!--]-->`);
      if (!__props.news.length) {
        _push(`<li class="py-6 text-ink-muted">No current announcements.</li>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</ul>`);
      if (__props.meetings.length) {
        _push(`<div class="mt-10"><h3 class="eyebrow mb-3">Conferences, schools &amp; workshops</h3><ul class="space-y-3"><!--[-->`);
        ssrRenderList(__props.meetings, (m) => {
          _push(`<li class="card p-4"><p class="text-sm text-ink-muted">${ssrInterpolate(unref(fmtDate)(m.start, { day: "numeric", month: "short" }))}`);
          if (m.end && m.end !== m.start) {
            _push(`<!--[--> – ${ssrInterpolate(unref(fmtDate)(m.end))}<!--]-->`);
          } else {
            _push(`<!---->`);
          }
          _push(`</p>`);
          if (m.url) {
            _push(ssrRenderComponent(_sfc_main$q, {
              href: m.url,
              class: "link font-serif"
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`${ssrInterpolate(m.name)}`);
                } else {
                  return [
                    createTextVNode(toDisplayString(m.name), 1)
                  ];
                }
              }),
              _: 2
            }, _parent));
          } else {
            _push(`<span class="font-serif">${ssrInterpolate(m.name)}</span>`);
          }
          _push(`</li>`);
        });
        _push(`<!--]--></ul></div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</section></div>`);
      _push(ssrRenderComponent(_sfc_main$j, { sections: rest.value }, null, _parent));
      _push(`<section class="mt-6 grid gap-px border border-rule bg-rule md:grid-cols-3" aria-label="Quick access">`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/people/Mathematics/fac/",
        class: "group bg-white p-6 hover:bg-paper"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`<p class="eyebrow"${_scopeId}>Directory</p><p class="mt-2 font-serif text-xl group-hover:underline decoration-gold"${_scopeId}>Mathematics faculty</p>`);
          } else {
            return [
              createVNode("p", { class: "eyebrow" }, "Directory"),
              createVNode("p", { class: "mt-2 font-serif text-xl group-hover:underline decoration-gold" }, "Mathematics faculty")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(ssrRenderComponent(unref(Link), {
        href: "/people/Physics/fac/",
        class: "group bg-white p-6 hover:bg-paper"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`<p class="eyebrow"${_scopeId}>Directory</p><p class="mt-2 font-serif text-xl group-hover:underline decoration-gold"${_scopeId}>Physics faculty</p>`);
          } else {
            return [
              createVNode("p", { class: "eyebrow" }, "Directory"),
              createVNode("p", { class: "mt-2 font-serif text-xl group-hover:underline decoration-gold" }, "Physics faculty")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(ssrRenderComponent(unref(Link), {
        href: "/academics/physics/publications/",
        class: "group bg-white p-6 hover:bg-paper"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`<p class="eyebrow"${_scopeId}>Research output</p><p class="mt-2 font-serif text-xl group-hover:underline decoration-gold"${_scopeId}>Publications</p>`);
          } else {
            return [
              createVNode("p", { class: "eyebrow" }, "Research output"),
              createVNode("p", { class: "mt-2 font-serif text-xl group-hover:underline decoration-gold" }, "Publications")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</section></div><!--]-->`);
    };
  }
});
const _sfc_setup$i = _sfc_main$i.setup;
_sfc_main$i.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Home.vue");
  return _sfc_setup$i ? _sfc_setup$i(props, ctx) : void 0;
};
const __vite_glob_0_25 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$i
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$h = /* @__PURE__ */ defineComponent({
  __name: "Meetings",
  __ssrInlineRender: true,
  props: {
    meetings: {},
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: "Conferences, Schools & Workshops",
        eyebrow: "Academic activities",
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri py-10"><ul class="max-w-4xl divide-y divide-rule border-y border-rule"><!--[-->`);
      ssrRenderList(__props.meetings.data, (m) => {
        _push(`<li class="flex gap-5 py-6">`);
        if (m.image) {
          _push(ssrRenderComponent(_sfc_main$r, {
            media: m.image,
            sizes: "128px",
            cover: "",
            "img-class": "hidden h-40 w-28 shrink-0 object-cover sm:block"
          }, null, _parent));
        } else {
          _push(`<!---->`);
        }
        _push(`<div class="min-w-0"><p class="eyebrow">${ssrInterpolate(m.kind)}`);
        if (m.scope) {
          _push(`<!--[--> · ${ssrInterpolate(m.scope)}<!--]-->`);
        } else {
          _push(`<!---->`);
        }
        _push(`</p><h2 class="mt-1 font-serif text-xl">`);
        if (m.url) {
          _push(`<a${ssrRenderAttr("href", m.url)} class="link" rel="noopener noreferrer" target="_blank">${ssrInterpolate(m.name)}<span class="sr-only"> (opens in a new tab)</span></a>`);
        } else {
          _push(`<!--[-->${ssrInterpolate(m.name)}<!--]-->`);
        }
        _push(`</h2><p class="mt-1 text-sm text-ink-muted"><time${ssrRenderAttr("datetime", m.start ?? void 0)}>${ssrInterpolate(unref(fmtDate)(m.start))}</time>`);
        if (m.end && m.end !== m.start) {
          _push(`<!--[--> – <time${ssrRenderAttr("datetime", m.end)}>${ssrInterpolate(unref(fmtDate)(m.end))}</time><!--]-->`);
        } else {
          _push(`<!---->`);
        }
        _push(`</p>`);
        if (m.description) {
          _push(`<div class="prose-hri mt-3 !text-base">${m.description ?? ""}</div>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div></li>`);
      });
      _push(`<!--]--></ul>`);
      _push(ssrRenderComponent(_sfc_main$L, {
        links: __props.meetings.links
      }, null, _parent));
      _push(`</div><!--]-->`);
    };
  }
});
const _sfc_setup$h = _sfc_main$h.setup;
_sfc_main$h.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Meetings.vue");
  return _sfc_setup$h ? _sfc_setup$h(props, ctx) : void 0;
};
const __vite_glob_0_26 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$h
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$g = /* @__PURE__ */ defineComponent({
  __name: "Index",
  __ssrInlineRender: true,
  props: {
    items: {},
    title: {},
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: __props.title,
        eyebrow: "Institute",
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri py-10"><ul class="max-w-4xl divide-y divide-rule border-y border-rule"><!--[-->`);
      ssrRenderList(__props.items.data, (n, i) => {
        _push(`<li class="flex gap-5 py-5">`);
        if (n.image) {
          _push(ssrRenderComponent(_sfc_main$r, {
            media: { ...n.image, alt: "" },
            sizes: "160px",
            cover: "",
            "img-class": "hidden h-24 w-36 shrink-0 object-cover sm:block"
          }, null, _parent));
        } else {
          _push(`<!---->`);
        }
        _push(`<div class="min-w-0"><p class="text-sm text-ink-muted"><time${ssrRenderAttr("datetime", n.date ?? void 0)}>${ssrInterpolate(unref(fmtDate)(n.date))}</time>`);
        if (n.kind === "award") {
          _push(`<!--[--> · Award<!--]-->`);
        } else {
          _push(`<!---->`);
        }
        _push(`</p><h2 class="mt-1 font-serif text-xl">`);
        _push(ssrRenderComponent(_sfc_main$q, {
          href: n.url,
          class: "link"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(n.title)}`);
            } else {
              return [
                createTextVNode(toDisplayString(n.title), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</h2></div></li>`);
      });
      _push(`<!--]--></ul>`);
      if (!__props.items.data.length) {
        _push(`<p class="text-ink-muted">No items.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(ssrRenderComponent(_sfc_main$L, {
        links: __props.items.links
      }, null, _parent));
      _push(`<p class="mt-8">`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/archives/",
        class: "link"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`News archive`);
          } else {
            return [
              createTextVNode("News archive")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(` · `);
      _push(ssrRenderComponent(unref(Link), {
        href: "/awards/",
        class: "link"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Awards &amp; honours`);
          } else {
            return [
              createTextVNode("Awards & honours")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</p></div><!--]-->`);
    };
  }
});
const _sfc_setup$g = _sfc_main$g.setup;
_sfc_main$g.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/News/Index.vue");
  return _sfc_setup$g ? _sfc_setup$g(props, ctx) : void 0;
};
const __vite_glob_0_27 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$g
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$f = /* @__PURE__ */ defineComponent({
  __name: "Show",
  __ssrInlineRender: true,
  props: {
    item: {},
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: __props.item.title,
        eyebrow: unref(fmtDate)(__props.item.date),
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<article class="container-hri py-12">`);
      if (__props.item.image) {
        _push(ssrRenderComponent(_sfc_main$r, {
          media: __props.item.image,
          caption: "",
          priority: "",
          sizes: "(min-width: 768px) 720px, 100vw",
          "img-class": "mx-auto mb-8 w-full max-w-3xl",
          class: "mx-auto mb-8 max-w-3xl"
        }, null, _parent));
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="prose-hri mx-auto">${__props.item.body ?? ""}</div></article><!--]-->`);
    };
  }
});
const _sfc_setup$f = _sfc_main$f.setup;
_sfc_main$f.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/News/Show.vue");
  return _sfc_setup$f ? _sfc_setup$f(props, ctx) : void 0;
};
const __vite_glob_0_28 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$f
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$e = /* @__PURE__ */ defineComponent({
  __name: "Page",
  __ssrInlineRender: true,
  props: {
    page: {},
    sections: {},
    siblings: {},
    preview: { type: Boolean },
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      if (__props.preview) {
        _push(`<div role="status" class="bg-gold-bright px-4 py-2 text-center font-semibold text-indigo-900">Preview: this version is not yet public.</div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div${ssrRenderAttr("lang", __props.page.locale)}>`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: __props.page.title,
        crumbs: __props.seo.breadcrumbs
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            if (__props.page.alternate) {
              _push2(`<p class="mt-5"${_scopeId}>`);
              _push2(ssrRenderComponent(unref(Link), {
                href: __props.page.alternate,
                class: "text-sm text-gold-bright underline",
                lang: __props.page.locale === "hi" ? "en" : "hi"
              }, {
                default: withCtx((_2, _push3, _parent3, _scopeId2) => {
                  if (_push3) {
                    _push3(`${ssrInterpolate(__props.page.locale === "hi" ? "Read in English" : "हिन्दी में पढ़ें")}`);
                  } else {
                    return [
                      createTextVNode(toDisplayString(__props.page.locale === "hi" ? "Read in English" : "हिन्दी में पढ़ें"), 1)
                    ];
                  }
                }),
                _: 1
              }, _parent2, _scopeId));
              _push2(`</p>`);
            } else {
              _push2(`<!---->`);
            }
          } else {
            return [
              __props.page.alternate ? (openBlock(), createBlock("p", {
                key: 0,
                class: "mt-5"
              }, [
                createVNode(unref(Link), {
                  href: __props.page.alternate,
                  class: "text-sm text-gold-bright underline",
                  lang: __props.page.locale === "hi" ? "en" : "hi"
                }, {
                  default: withCtx(() => [
                    createTextVNode(toDisplayString(__props.page.locale === "hi" ? "Read in English" : "हिन्दी में पढ़ें"), 1)
                  ]),
                  _: 1
                }, 8, ["href", "lang"])
              ])) : createCommentVNode("", true)
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`<div class="${ssrRenderClass([__props.siblings.length > 1 && "lg:grid-cols-12", "container-hri grid grid-cols-1 gap-12 py-12 [&>*]:min-w-0"])}">`);
      if (__props.siblings.length > 1) {
        _push(`<nav aria-label="In this section" class="lg:col-span-3"><div class="lg:sticky lg:top-28"><p class="eyebrow mb-3">In this section</p><ul class="border-l border-rule"><!--[-->`);
        ssrRenderList(__props.siblings, (s) => {
          _push(`<li>`);
          _push(ssrRenderComponent(unref(Link), {
            href: s.url,
            "aria-current": s.current ? "page" : void 0,
            class: ["-ml-px block border-l-2 py-1.5 pl-4 text-sm", s.current ? "border-gold font-semibold text-ink" : "border-transparent text-ink-soft hover:border-ink-muted hover:text-ink"]
          }, {
            default: withCtx((_, _push2, _parent2, _scopeId) => {
              if (_push2) {
                _push2(`${ssrInterpolate(s.label)}`);
              } else {
                return [
                  createTextVNode(toDisplayString(s.label), 1)
                ];
              }
            }),
            _: 2
          }, _parent));
          _push(`</li>`);
        });
        _push(`<!--]--></ul></div></nav>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<article class="${ssrRenderClass(__props.siblings.length > 1 ? "lg:col-span-9" : __props.page.layout === "wide" ? "" : "mx-auto w-full max-w-4xl")}">`);
      _push(ssrRenderComponent(_sfc_main$j, {
        sections: __props.sections,
        narrow: __props.siblings.length > 1
      }, null, _parent));
      if (__props.page.updated) {
        _push(`<p class="mt-12 border-t border-rule pt-4 text-sm text-ink-muted">Last updated: <time${ssrRenderAttr("datetime", __props.page.updated)}>${ssrInterpolate(unref(fmtDate)(__props.page.updated))}</time></p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</article></div></div><!--]-->`);
    };
  }
});
const _sfc_setup$e = _sfc_main$e.setup;
_sfc_main$e.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Page.vue");
  return _sfc_setup$e ? _sfc_setup$e(props, ctx) : void 0;
};
const __vite_glob_0_29 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$e
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$d = /* @__PURE__ */ defineComponent({
  __name: "Alumni",
  __ssrInlineRender: true,
  props: {
    discipline: {},
    groups: {},
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: "Alumni & Past Members",
        eyebrow: __props.discipline.name,
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri py-10"><!--[-->`);
      ssrRenderList(__props.groups, (list, g) => {
        _push(`<section class="mb-10"${ssrRenderAttr("aria-labelledby", `g-${g}`)}><h2${ssrRenderAttr("id", `g-${g}`)} class="mb-3 border-b border-ink pb-2 font-serif text-2xl">${ssrInterpolate(g)}</h2><ul class="grid gap-x-8 gap-y-2 sm:grid-cols-2 lg:grid-cols-3"><!--[-->`);
        ssrRenderList(list, (p, i) => {
          _push(`<li><span class="font-medium">${ssrInterpolate(p.name)}</span> <span class="text-sm text-ink-muted">${ssrInterpolate(p.designation)}`);
          if (p.period) {
            _push(`<!--[-->, ${ssrInterpolate(p.period)}<!--]-->`);
          } else {
            _push(`<!---->`);
          }
          _push(`</span></li>`);
        });
        _push(`<!--]--></ul></section>`);
      });
      _push(`<!--]-->`);
      if (!Object.keys(__props.groups).length) {
        _push(`<p class="text-ink-muted">The alumni list is being compiled.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><!--]-->`);
    };
  }
});
const _sfc_setup$d = _sfc_main$d.setup;
_sfc_main$d.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/People/Alumni.vue");
  return _sfc_setup$d ? _sfc_setup$d(props, ctx) : void 0;
};
const __vite_glob_0_30 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$d
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$c = /* @__PURE__ */ defineComponent({
  __name: "Discipline",
  __ssrInlineRender: true,
  props: {
    discipline: {},
    groups: {},
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: `People in ${__props.discipline.name}`,
        eyebrow: "Directory",
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri py-12"><ul class="grid gap-px border border-rule bg-rule sm:grid-cols-2 lg:grid-cols-3"><!--[-->`);
      ssrRenderList(__props.groups, (g) => {
        _push(`<li class="bg-white">`);
        _push(ssrRenderComponent(unref(Link), {
          href: g.url,
          class: "group block p-6 hover:bg-paper"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`<span class="font-serif text-4xl text-gold"${_scopeId}>${ssrInterpolate(g.count)}</span><span class="mt-2 block font-serif text-xl text-ink group-hover:underline decoration-gold"${_scopeId}>${ssrInterpolate(g.label)}</span>`);
            } else {
              return [
                createVNode("span", { class: "font-serif text-4xl text-gold" }, toDisplayString(g.count), 1),
                createVNode("span", { class: "mt-2 block font-serif text-xl text-ink group-hover:underline decoration-gold" }, toDisplayString(g.label), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</li>`);
      });
      _push(`<!--]--></ul>`);
      if (!__props.groups.length) {
        _push(`<p class="text-ink-muted">The directory for this group is being updated.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<p class="mt-8">`);
      _push(ssrRenderComponent(unref(Link), {
        href: `/academics/${__props.discipline.slug.toLowerCase()}/alumni/`,
        class: "link"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Alumni and past members`);
          } else {
            return [
              createTextVNode("Alumni and past members")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</p></div><!--]-->`);
    };
  }
});
const _sfc_setup$c = _sfc_main$c.setup;
_sfc_main$c.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/People/Discipline.vue");
  return _sfc_setup$c ? _sfc_setup$c(props, ctx) : void 0;
};
const __vite_glob_0_31 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$c
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$b = /* @__PURE__ */ defineComponent({
  __name: "Index",
  __ssrInlineRender: true,
  props: {
    discipline: {},
    group: {},
    people: {},
    groups: {},
    seo: {}
  },
  setup(__props) {
    const props = __props;
    const filter = ref("");
    const shown = computed(() => {
      const f = filter.value.trim().toLowerCase();
      return f ? props.people.filter((p) => (p.name + " " + (p.research ?? "")).toLowerCase().includes(f)) : props.people;
    });
    const initials = (n) => n.split(" ").filter(Boolean).map((w) => w[0]).slice(0, 2).join("");
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: __props.group.label,
        eyebrow: __props.discipline.name,
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri py-10"><nav aria-label="People groups" class="-mx-1 mb-8 flex flex-wrap gap-2"><!--[-->`);
      ssrRenderList(__props.groups, (g) => {
        _push(ssrRenderComponent(unref(Link), {
          key: g.url,
          href: g.url,
          "aria-current": g.current ? "page" : void 0,
          class: ["border px-3 py-1.5 text-sm", g.current ? "border-ink bg-ink text-white" : "border-rule bg-white text-ink hover:border-ink"]
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(g.label)}`);
            } else {
              return [
                createTextVNode(toDisplayString(g.label), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
      });
      _push(`<!--]--></nav><div class="mb-6 max-w-md"><label for="people-filter" class="field-label">Filter by name or research area</label><input id="people-filter"${ssrRenderAttr("value", filter.value)} type="search" class="field"></div><p class="sr-only" role="status" aria-live="polite">${ssrInterpolate(shown.value.length)} people shown</p><ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"><!--[-->`);
      ssrRenderList(shown.value, (p) => {
        _push(`<li class="card group relative flex gap-4 p-5 hover:border-ink">`);
        if (p.photo) {
          _push(ssrRenderComponent(_sfc_main$r, {
            media: { ...p.photo, alt: "" },
            sizes: "80px",
            cover: "",
            "img-class": "h-24 w-20 shrink-0 object-cover grayscale-[30%]"
          }, null, _parent));
        } else {
          _push(`<div class="flex h-24 w-20 shrink-0 items-center justify-center bg-paper-deep font-serif text-2xl text-ink-muted" aria-hidden="true">${ssrInterpolate(initials(p.name))}</div>`);
        }
        _push(`<div class="min-w-0"><h2 class="font-serif text-lg leading-snug">`);
        _push(ssrRenderComponent(unref(Link), {
          href: p.url,
          class: "after:absolute after:inset-0 group-hover:underline decoration-gold underline-offset-4"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(p.name)}`);
            } else {
              return [
                createTextVNode(toDisplayString(p.name), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</h2><p class="text-sm text-ink-muted">${ssrInterpolate(p.designation)}</p>`);
        if (p.research) {
          _push(`<p class="mt-2 text-sm text-ink-soft">${ssrInterpolate(p.research)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div></li>`);
      });
      _push(`<!--]--></ul>`);
      if (!shown.value.length) {
        _push(`<p class="text-ink-muted">No matching people.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div><!--]-->`);
    };
  }
});
const _sfc_setup$b = _sfc_main$b.setup;
_sfc_main$b.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/People/Index.vue");
  return _sfc_setup$b ? _sfc_setup$b(props, ctx) : void 0;
};
const __vite_glob_0_32 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$b
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$a = /* @__PURE__ */ defineComponent({
  __name: "Show",
  __ssrInlineRender: true,
  props: {
    person: {},
    top: {},
    publications: {},
    discipline: {},
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: __props.person.name,
        eyebrow: __props.person.positions.map((p) => `${p.title}, ${p.discipline}`).join(" · "),
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri grid grid-cols-1 gap-12 py-12 lg:grid-cols-12 [&amp;&gt;*]:min-w-0"><aside class="lg:col-span-4">`);
      if (__props.person.photo) {
        _push(ssrRenderComponent(_sfc_main$r, {
          media: __props.person.photo,
          sizes: "(min-width: 768px) 320px, 100vw",
          priority: "",
          "img-class": "mb-6 w-full max-w-xs border border-rule object-cover"
        }, null, _parent));
      } else {
        _push(`<!---->`);
      }
      _push(`<dl class="space-y-4 text-sm">`);
      if (__props.person.email) {
        _push(`<div><dt class="eyebrow">E-mail</dt><dd class="mt-1 text-ink">${ssrInterpolate(__props.person.email)}</dd></div>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.person.phone) {
        _push(`<div><dt class="eyebrow">Office telephone</dt><dd class="mt-1 text-ink">${ssrInterpolate(__props.person.phone)}</dd></div>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.person.room) {
        _push(`<div><dt class="eyebrow">Office</dt><dd class="mt-1 text-ink">Room ${ssrInterpolate(__props.person.room)}</dd></div>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.person.website) {
        _push(`<div><dt class="eyebrow">Website</dt><dd class="mt-1"><a${ssrRenderAttr("href", __props.person.website)} class="link break-all" rel="noopener noreferrer" target="_blank">${ssrInterpolate(__props.person.website.replace(/^https?:\/\//, ""))}<span class="sr-only"> (opens in a new tab)</span></a></dd></div>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.person.orcid) {
        _push(`<div><dt class="eyebrow">ORCID</dt><dd class="mt-1"><a${ssrRenderAttr("href", `https://orcid.org/${__props.person.orcid}`)} class="link" rel="noopener noreferrer" target="_blank">${ssrInterpolate(__props.person.orcid)}</a></dd></div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</dl></aside><div class="lg:col-span-8">`);
      if (__props.person.research) {
        _push(`<section aria-labelledby="ra" class="mb-10"><h2 id="ra" class="font-serif text-2xl">Research</h2><p class="prose-hri mt-3">${ssrInterpolate(__props.person.research)}</p>`);
        if (__props.person.interests) {
          _push(`<p class="mt-3 text-ink-soft">${ssrInterpolate(__props.person.interests)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</section>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.person.biography) {
        _push(`<section aria-labelledby="bio" class="mb-10"><h2 id="bio" class="font-serif text-2xl">Biography</h2><div class="prose-hri mt-3">${__props.person.biography ?? ""}</div></section>`);
      } else {
        _push(`<!---->`);
      }
      if (__props.top.length) {
        _push(`<section aria-labelledby="top" class="mb-10"><h2 id="top" class="font-serif text-2xl">Selected publications</h2><ol class="mt-4 space-y-3"><!--[-->`);
        ssrRenderList(__props.top, (p) => {
          _push(`<li class="border-l-2 border-gold pl-4">`);
          if (p.url) {
            _push(`<a${ssrRenderAttr("href", p.url)} class="link font-serif" rel="noopener noreferrer" target="_blank">${ssrInterpolate(p.title)}</a>`);
          } else {
            _push(`<span class="font-serif">${ssrInterpolate(p.title)}</span>`);
          }
          _push(`<p class="text-sm text-ink-muted">${ssrInterpolate([p.journal, p.year].filter(Boolean).join(", "))}</p></li>`);
        });
        _push(`<!--]--></ol></section>`);
      } else {
        _push(`<!---->`);
      }
      if (Object.keys(__props.publications).length) {
        _push(`<section aria-labelledby="pubs"><h2 id="pubs" class="font-serif text-2xl">Publications at HRI</h2><!--[-->`);
        ssrRenderList(__props.publications, (list, year) => {
          _push(`<div class="mt-6"><h3 class="eyebrow mb-2">${ssrInterpolate(year || "Undated")}</h3><ul class="space-y-3"><!--[-->`);
          ssrRenderList(list, (p) => {
            _push(`<li>`);
            if (p.url) {
              _push(`<a${ssrRenderAttr("href", p.url)} class="link" rel="noopener noreferrer" target="_blank">${ssrInterpolate(p.title)}</a>`);
            } else {
              _push(`<span>${ssrInterpolate(p.title)}</span>`);
            }
            _push(`<span class="text-sm text-ink-muted">${ssrInterpolate(p.journal ? ` · ${p.journal}` : "")}</span>`);
            if (p.arxiv_id) {
              _push(`<a${ssrRenderAttr("href", `https://arxiv.org/abs/${p.arxiv_id}`)} class="ml-2 text-sm text-gold underline" rel="noopener noreferrer" target="_blank">arXiv:${ssrInterpolate(p.arxiv_id)}</a>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</li>`);
          });
          _push(`<!--]--></ul></div>`);
        });
        _push(`<!--]--></section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</div></div><!--]-->`);
    };
  }
});
const _sfc_setup$a = _sfc_main$a.setup;
_sfc_main$a.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/People/Show.vue");
  return _sfc_setup$a ? _sfc_setup$a(props, ctx) : void 0;
};
const __vite_glob_0_33 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$a
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$9 = /* @__PURE__ */ defineComponent({
  __name: "Publications",
  __ssrInlineRender: true,
  props: {
    discipline: {},
    publications: {},
    years: {},
    kinds: {},
    filters: {},
    seo: {}
  },
  setup(__props) {
    const props = __props;
    const f = reactive({ year: props.filters.year ?? "", kind: props.filters.kind ?? "", q: props.filters.q ?? "" });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: `Publications in ${__props.discipline.name}`,
        eyebrow: "Research output",
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri py-10"><form class="mb-8 grid gap-4 border border-rule bg-white p-5 md:grid-cols-4" role="search" aria-label="Filter publications"><div class="md:col-span-2"><label for="pq" class="field-label">Title or author</label><input id="pq"${ssrRenderAttr("value", f.q)} type="search" class="field"></div><div><label for="py" class="field-label">Year</label><select id="py" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(f.year) ? ssrLooseContain(f.year, "") : ssrLooseEqual(f.year, "")) ? " selected" : ""}>All years</option><!--[-->`);
      ssrRenderList(__props.years, (y) => {
        _push(`<option${ssrRenderAttr("value", y)}${ssrIncludeBooleanAttr(Array.isArray(f.year) ? ssrLooseContain(f.year, y) : ssrLooseEqual(f.year, y)) ? " selected" : ""}>${ssrInterpolate(y)}</option>`);
      });
      _push(`<!--]--></select></div><div><label for="pk" class="field-label">Type</label><select id="pk" class="field"><option value=""${ssrIncludeBooleanAttr(Array.isArray(f.kind) ? ssrLooseContain(f.kind, "") : ssrLooseEqual(f.kind, "")) ? " selected" : ""}>All</option><!--[-->`);
      ssrRenderList(__props.kinds, (l, k) => {
        _push(`<option${ssrRenderAttr("value", k)}${ssrIncludeBooleanAttr(Array.isArray(f.kind) ? ssrLooseContain(f.kind, k) : ssrLooseEqual(f.kind, k)) ? " selected" : ""}>${ssrInterpolate(l)}</option>`);
      });
      _push(`<!--]--></select></div><div class="md:col-span-4"><button class="btn btn-primary" type="submit">Apply filters</button></div></form><p class="mb-4 text-sm text-ink-muted" role="status">${ssrInterpolate(__props.publications.total)} publications</p><ol class="divide-y divide-rule border-y border-rule"><!--[-->`);
      ssrRenderList(__props.publications.data, (p) => {
        _push(`<li class="py-5"><p class="font-serif text-lg leading-snug">`);
        if (p.url) {
          _push(`<a${ssrRenderAttr("href", p.url)} class="link" rel="noopener noreferrer" target="_blank">${ssrInterpolate(p.title)}</a>`);
        } else {
          _push(`<!--[-->${ssrInterpolate(p.title)}<!--]-->`);
        }
        _push(`</p><p class="mt-1 text-sm text-ink-soft"><!--[-->`);
        ssrRenderList(p.authors, (a, i) => {
          _push(`<!--[--><a${ssrRenderAttr("href", a.url)} class="link">${ssrInterpolate(a.name)}</a>`);
          if (i < p.authors.length - 1) {
            _push(`<!--[-->, <!--]-->`);
          } else {
            _push(`<!---->`);
          }
          _push(`<!--]-->`);
        });
        _push(`<!--]-->`);
        if (p.others) {
          _push(`<!--[-->${ssrInterpolate(p.authors.length ? "; " : "")}${ssrInterpolate(p.others)}<!--]-->`);
        } else {
          _push(`<!---->`);
        }
        _push(`</p><p class="mt-1 text-sm text-ink-muted">${ssrInterpolate([p.journal, p.year].filter(Boolean).join(", "))} · ${ssrInterpolate(p.kind)} `);
        if (p.arxiv) {
          _push(`<a${ssrRenderAttr("href", `https://arxiv.org/abs/${p.arxiv}`)} class="ml-2 text-gold underline" rel="noopener noreferrer" target="_blank">arXiv:${ssrInterpolate(p.arxiv)}</a>`);
        } else {
          _push(`<!---->`);
        }
        if (p.doi) {
          _push(`<a${ssrRenderAttr("href", `https://doi.org/${p.doi}`)} class="ml-2 text-gold underline" rel="noopener noreferrer" target="_blank">DOI</a>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</p></li>`);
      });
      _push(`<!--]--></ol>`);
      _push(ssrRenderComponent(_sfc_main$L, {
        links: __props.publications.links
      }, null, _parent));
      _push(`</div><!--]-->`);
    };
  }
});
const _sfc_setup$9 = _sfc_main$9.setup;
_sfc_main$9.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Publications.vue");
  return _sfc_setup$9 ? _sfc_setup$9(props, ctx) : void 0;
};
const __vite_glob_0_34 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$9
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$8 = /* @__PURE__ */ defineComponent({
  __name: "Search",
  __ssrInlineRender: true,
  props: {
    q: {},
    type: {},
    types: {},
    results: {},
    seo: {}
  },
  setup(__props) {
    const props = __props;
    const term = ref(props.q);
    const go = (type) => router.get("/search", { q: term.value, ...type ? { type } : {} }, { preserveState: true });
    const total = () => Object.values(props.results).reduce((n, r) => n + r.length, 0);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: "Search",
        eyebrow: "HRI",
        crumbs: __props.seo.breadcrumbs
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`<form role="search" class="mt-6 flex max-w-2xl"${_scopeId}><label for="sq" class="sr-only"${_scopeId}>Search people, publications, seminars, pages and documents</label><input id="sq"${ssrRenderAttr("value", term.value)} type="search" class="w-full border-0 bg-white px-4 py-3 text-ink" placeholder="e.g. modular forms, quantum entanglement, admission" autofocus${_scopeId}><button type="submit" class="btn btn-gold"${_scopeId}>Search</button></form>`);
          } else {
            return [
              createVNode("form", {
                role: "search",
                class: "mt-6 flex max-w-2xl",
                onSubmit: withModifiers(($event) => go(__props.type), ["prevent"])
              }, [
                createVNode("label", {
                  for: "sq",
                  class: "sr-only"
                }, "Search people, publications, seminars, pages and documents"),
                withDirectives(createVNode("input", {
                  id: "sq",
                  "onUpdate:modelValue": ($event) => term.value = $event,
                  type: "search",
                  class: "w-full border-0 bg-white px-4 py-3 text-ink",
                  placeholder: "e.g. modular forms, quantum entanglement, admission",
                  autofocus: ""
                }, null, 8, ["onUpdate:modelValue"]), [
                  [vModelText, term.value]
                ]),
                createVNode("button", {
                  type: "submit",
                  class: "btn btn-gold"
                }, "Search")
              ], 40, ["onSubmit"])
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`<div class="container-hri grid gap-10 py-10 lg:grid-cols-12"><nav aria-label="Filter results" class="lg:col-span-3"><ul class="space-y-1"><li><button type="button" class="${ssrRenderClass([!__props.type ? "bg-ink text-white" : "hover:bg-paper-deep", "w-full px-3 py-2 text-left text-sm"])}"${ssrRenderAttr("aria-pressed", !__props.type)}>All results</button></li><!--[-->`);
      ssrRenderList(__props.types, (label, k) => {
        _push(`<li><button type="button" class="${ssrRenderClass([__props.type === k ? "bg-ink text-white" : "hover:bg-paper-deep", "w-full px-3 py-2 text-left text-sm"])}"${ssrRenderAttr("aria-pressed", __props.type === k)}>${ssrInterpolate(label)}</button></li>`);
      });
      _push(`<!--]--></ul></nav><div class="lg:col-span-9" aria-live="polite">`);
      if (__props.q && !total()) {
        _push(`<p class="text-ink-muted">No results for “${ssrInterpolate(__props.q)}”. Try fewer or different words.</p>`);
      } else if (!__props.q) {
        _push(`<p class="text-ink-muted">Enter at least two characters.</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<!--[-->`);
      ssrRenderList(__props.results, (list, k) => {
        _push(`<section class="mb-10"${ssrRenderAttr("aria-labelledby", `sr-${k}`)}><h2${ssrRenderAttr("id", `sr-${k}`)} class="mb-2 border-b border-ink pb-2 font-serif text-2xl">${ssrInterpolate(__props.types[k])} <span class="text-base text-ink-muted">(${ssrInterpolate(list.length)})</span></h2><ul class="divide-y divide-rule"><!--[-->`);
        ssrRenderList(list, (r, i) => {
          _push(`<li class="py-3">`);
          _push(ssrRenderComponent(_sfc_main$q, {
            href: r.url,
            class: "link font-serif text-lg"
          }, {
            default: withCtx((_, _push2, _parent2, _scopeId) => {
              if (_push2) {
                _push2(`${ssrInterpolate(r.title)}`);
              } else {
                return [
                  createTextVNode(toDisplayString(r.title), 1)
                ];
              }
            }),
            _: 2
          }, _parent));
          if (r.meta) {
            _push(`<p class="text-sm text-ink-muted">${ssrInterpolate(r.meta)}</p>`);
          } else {
            _push(`<!---->`);
          }
          if (r.snippet) {
            _push(`<p class="mt-1 line-clamp-2 text-sm text-ink-soft">${ssrInterpolate(r.snippet)}</p>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</li>`);
        });
        _push(`<!--]--></ul>`);
        if (!__props.type && list.length >= 8) {
          _push(`<button type="button" class="link mt-2 text-sm">More ${ssrInterpolate(__props.types[k].toLowerCase())}</button>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</section>`);
      });
      _push(`<!--]--></div></div><!--]-->`);
    };
  }
});
const _sfc_setup$8 = _sfc_main$8.setup;
_sfc_main$8.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Search.vue");
  return _sfc_setup$8 ? _sfc_setup$8(props, ctx) : void 0;
};
const __vite_glob_0_35 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$8
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$7 = /* @__PURE__ */ defineComponent({
  __name: "Sitemap",
  __ssrInlineRender: true,
  props: {
    sections: {},
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: "Sitemap",
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri columns-1 gap-10 py-10 md:columns-2 lg:columns-3"><!--[-->`);
      ssrRenderList(__props.sections, (links, name) => {
        _push(`<section class="mb-8 break-inside-avoid"><h2 class="mb-2 font-serif text-xl">${ssrInterpolate(name)}</h2><ul class="space-y-1 text-sm"><!--[-->`);
        ssrRenderList(links, (l) => {
          _push(`<li>`);
          _push(ssrRenderComponent(_sfc_main$q, {
            href: l.url,
            class: "link"
          }, {
            default: withCtx((_, _push2, _parent2, _scopeId) => {
              if (_push2) {
                _push2(`${ssrInterpolate(l.title)}`);
              } else {
                return [
                  createTextVNode(toDisplayString(l.title), 1)
                ];
              }
            }),
            _: 2
          }, _parent));
          _push(`</li>`);
        });
        _push(`<!--]--></ul></section>`);
      });
      _push(`<!--]--></div><!--]-->`);
    };
  }
});
const _sfc_setup$7 = _sfc_main$7.setup;
_sfc_main$7.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Sitemap.vue");
  return _sfc_setup$7 ? _sfc_setup$7(props, ctx) : void 0;
};
const __vite_glob_0_36 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$7
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$6 = /* @__PURE__ */ defineComponent({
  __name: "Talks",
  __ssrInlineRender: true,
  props: {
    title: {},
    talks: {},
    when: {},
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: __props.title,
        eyebrow: "Academic activities",
        crumbs: __props.seo.breadcrumbs
      }, null, _parent));
      _push(`<div class="container-hri py-10"><nav aria-label="Time period" class="mb-6 flex gap-2">`);
      _push(ssrRenderComponent(unref(Link), {
        href: "?when=upcoming",
        "aria-current": __props.when === "upcoming" ? "page" : void 0,
        class: ["border px-4 py-2 text-sm", __props.when === "upcoming" ? "border-ink bg-ink text-white" : "border-rule bg-white"]
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Upcoming`);
          } else {
            return [
              createTextVNode("Upcoming")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(ssrRenderComponent(unref(Link), {
        href: "?when=past",
        "aria-current": __props.when === "past" ? "page" : void 0,
        class: ["border px-4 py-2 text-sm", __props.when === "past" ? "border-ink bg-ink text-white" : "border-rule bg-white"]
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Past`);
          } else {
            return [
              createTextVNode("Past")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</nav><div class="max-w-4xl divide-y divide-rule border-y border-rule"><!--[-->`);
      ssrRenderList(__props.talks.data, (t) => {
        _push(ssrRenderComponent(_sfc_main$k, {
          key: t.id,
          talk: t,
          "heading-level": "h2"
        }, null, _parent));
      });
      _push(`<!--]--></div>`);
      if (!__props.talks.data.length) {
        _push(`<p class="py-6 text-ink-muted">${ssrInterpolate(__props.when === "upcoming" ? "No talks are scheduled at the moment." : "No past talks found.")}</p>`);
      } else {
        _push(`<!---->`);
      }
      _push(ssrRenderComponent(_sfc_main$L, {
        links: __props.talks.links
      }, null, _parent));
      _push(`</div><!--]-->`);
    };
  }
});
const _sfc_setup$6 = _sfc_main$6.setup;
_sfc_main$6.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Talks.vue");
  return _sfc_setup$6 ? _sfc_setup$6(props, ctx) : void 0;
};
const __vite_glob_0_37 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$6
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$5 = /* @__PURE__ */ defineComponent({
  __name: "Tenders",
  __ssrInlineRender: true,
  props: {
    tenders: {},
    archive: { type: Boolean },
    seo: {}
  },
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(_sfc_main$s, {
        title: "Tenders",
        eyebrow: "Procurement",
        crumbs: __props.seo.breadcrumbs,
        lead: "Bids are also published on the Central Public Procurement Portal / GeM as applicable."
      }, null, _parent));
      _push(`<div class="container-hri py-10"><nav aria-label="Tender listings" class="mb-6 flex gap-2">`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/tenders/",
        "aria-current": !__props.archive ? "page" : void 0,
        class: ["border px-4 py-2 text-sm", !__props.archive ? "border-ink bg-ink text-white" : "border-rule bg-white"]
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Current`);
          } else {
            return [
              createTextVNode("Current")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(ssrRenderComponent(unref(Link), {
        href: "/tenders/?show=archive",
        "aria-current": __props.archive ? "page" : void 0,
        class: ["border px-4 py-2 text-sm", __props.archive ? "border-ink bg-ink text-white" : "border-rule bg-white"]
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Archive`);
          } else {
            return [
              createTextVNode("Archive")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</nav><div class="overflow-x-auto border border-rule bg-white"><table class="w-full text-left text-sm"><caption class="sr-only">${ssrInterpolate(__props.archive ? "Archived" : "Current")} tenders</caption><thead class="bg-paper-deep"><tr><th scope="col" class="p-3">Reference</th><th scope="col" class="p-3">Description</th><th scope="col" class="p-3">Submission deadline</th><th scope="col" class="p-3">Opening</th></tr></thead><tbody class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.tenders.data, (t) => {
        _push(`<tr class="align-top"><th scope="row" class="p-3 font-medium">${ssrInterpolate(t.ref)}`);
        if (t.category) {
          _push(`<div class="font-normal text-ink-muted">${ssrInterpolate(t.category)}</div>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</th><td class="p-3"><div class="prose-hri !text-sm">${t.description ?? ""}</div>`);
        if (t.file) {
          _push(`<a${ssrRenderAttr("href", t.file)} class="link mt-2 inline-block">Tender document</a>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td><td class="p-3 whitespace-nowrap">${ssrInterpolate(unref(fmtDateTime)(t.deadline))}`);
        if (t.extended) {
          _push(`<div class="font-semibold text-alert">Extended: ${ssrInterpolate(unref(fmtDateTime)(t.extended))}</div>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</td><td class="p-3 whitespace-nowrap">${ssrInterpolate(unref(fmtDateTime)(t.opening))}</td></tr>`);
      });
      _push(`<!--]-->`);
      if (!__props.tenders.data.length) {
        _push(`<tr><td colspan="4" class="p-6 text-ink-muted">No tenders.</td></tr>`);
      } else {
        _push(`<!---->`);
      }
      _push(`</tbody></table></div>`);
      _push(ssrRenderComponent(_sfc_main$L, {
        links: __props.tenders.links
      }, null, _parent));
      _push(`</div><!--]-->`);
    };
  }
});
const _sfc_setup$5 = _sfc_main$5.setup;
_sfc_main$5.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Site/Tenders.vue");
  return _sfc_setup$5 ? _sfc_setup$5(props, ctx) : void 0;
};
const __vite_glob_0_38 = /* @__PURE__ */ Object.freeze(/* @__PURE__ */ Object.defineProperty({
  __proto__: null,
  default: _sfc_main$5
}, Symbol.toStringTag, { value: "Module" }));
const _sfc_main$4 = /* @__PURE__ */ defineComponent({
  __name: "Logo",
  __ssrInlineRender: true,
  props: {
    inverse: { type: Boolean }
  },
  setup(__props) {
    const emblem = computed(() => usePage().props.site?.emblem ?? null);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<span${ssrRenderAttrs(mergeProps({ class: "flex min-w-0 max-w-full items-center gap-2 sm:gap-3" }, _attrs))}>`);
      if (emblem.value) {
        _push(`<img${ssrRenderAttr("src", emblem.value.url)}${ssrRenderAttr("alt", emblem.value.alt)}${ssrRenderAttr("width", Math.round(emblem.value.width * 44 / emblem.value.height))} height="44" class="${ssrRenderClass([__props.inverse ? "rounded-sm bg-white/95 p-0.5" : "", "h-9 w-auto shrink-0 sm:h-11"])}" decoding="async" fetchpriority="high">`);
      } else {
        _push(`<svg viewBox="0 0 48 48" class="h-9 w-9 shrink-0 sm:h-11 sm:w-11" aria-hidden="true"><rect width="48" height="48" rx="2"${ssrRenderAttr("fill", __props.inverse ? "#faf8f3" : "#14213d")}></rect><path d="M8 34 A16 16 0 0 1 40 34 M16 34 A8 8 0 0 1 32 34 M20 34 A4 4 0 0 1 28 34" fill="none" stroke="#d9a441" stroke-width="2"></path><line x1="6" y1="34.5" x2="42" y2="34.5"${ssrRenderAttr("stroke", __props.inverse ? "#14213d" : "#faf8f3")} stroke-width="1.5"></line></svg>`);
      }
      _push(`<span class="min-w-0 leading-tight sm:whitespace-nowrap"><span class="${ssrRenderClass([__props.inverse ? "text-white" : "text-ink", "block font-serif text-[clamp(0.9rem,3.6vw,1rem)] font-semibold tracking-tight text-balance sm:text-lg 2xl:text-xl"])}">`);
      if (__props.inverse) {
        _push(`<!--[-->Harish-Chandra Research Institute<!--]-->`);
      } else {
        _push(`<!--[--><abbr title="Harish-Chandra Research Institute" class="no-underline sm:hidden" aria-hidden="true">HRI</abbr><span class="sr-only">Harish-Chandra Research Institute</span><span class="hidden sm:inline" aria-hidden="true">Harish-Chandra Research Institute</span><!--]-->`);
      }
      _push(`</span><span class="${ssrRenderClass([__props.inverse ? "text-[#c8cfdd]" : "text-ink-muted", "mt-0.5 block text-[0.7rem] sm:text-xs"])}" lang="hi">हरीश-चंद्र अनुसंधान संस्थान · Prayagraj</span></span></span>`);
    };
  }
});
const _sfc_setup$4 = _sfc_main$4.setup;
_sfc_main$4.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/Logo.vue");
  return _sfc_setup$4 ? _sfc_setup$4(props, ctx) : void 0;
};
const _sfc_main$3 = /* @__PURE__ */ defineComponent({
  __name: "MainNav",
  __ssrInlineRender: true,
  props: {
    items: {}
  },
  setup(__props) {
    const props = __props;
    const open = ref(null);
    const root = ref(null);
    const buttons = ref([]);
    const close = (refocus = false) => {
      if (refocus && open.value !== null) buttons.value[open.value]?.focus();
      open.value = null;
    };
    const onDoc = (e) => root.value && !root.value.contains(e.target) && close();
    let off;
    onMounted(() => {
      document.addEventListener("click", onDoc);
      off = router.on("navigate", () => close());
    });
    onBeforeUnmount(() => {
      document.removeEventListener("click", onDoc);
      off?.();
    });
    const hasKids = (i) => i.children.length > 0;
    const wide = (i) => i.children.some((c) => c.children.length > 0);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<nav${ssrRenderAttrs(mergeProps({
        ref_key: "root",
        ref: root,
        "aria-label": "Main",
        class: "hidden xl:block"
      }, _attrs))}><ul class="flex items-stretch gap-1"><!--[-->`);
      ssrRenderList(props.items, (item, i) => {
        _push(`<li class="relative">`);
        if (hasKids(item)) {
          _push(`<!--[--><button type="button" class="flex h-full items-center gap-1 px-2.5 py-4 text-[0.92rem] font-medium whitespace-nowrap text-ink hover:text-gold"${ssrRenderAttr("aria-expanded", open.value === i)}${ssrRenderAttr("aria-controls", `nav-panel-${i}`)}>${ssrInterpolate(item.label)} <svg class="${ssrRenderClass([open.value === i && "rotate-180", "h-3 w-3 transition-transform"])}" viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.6"></path></svg></button><div${ssrRenderAttr("id", `nav-panel-${i}`)} class="${ssrRenderClass([wide(item) ? "left-1/2 w-[min(56rem,90vw)] -translate-x-1/2 p-6" : "left-0 w-72 p-3", "absolute top-full z-40 border border-rule bg-white shadow-xl"])}" style="${ssrRenderStyle(open.value === i ? null : { display: "none" })}">`);
          if (wide(item)) {
            _push(`<div class="grid grid-cols-3 gap-x-8 gap-y-2"><div class="col-span-1 space-y-1"><p class="eyebrow mb-2">${ssrInterpolate(item.label)}</p><!--[-->`);
            ssrRenderList(item.children.filter((c) => !c.children.length), (c) => {
              _push(ssrRenderComponent(_sfc_main$q, {
                key: c.label,
                href: c.url,
                "new-tab": c.newTab,
                class: "block rounded-sm px-2 py-1.5 text-ink hover:bg-paper-deep"
              }, {
                default: withCtx((_, _push2, _parent2, _scopeId) => {
                  if (_push2) {
                    _push2(`${ssrInterpolate(c.label)}`);
                  } else {
                    return [
                      createTextVNode(toDisplayString(c.label), 1)
                    ];
                  }
                }),
                _: 2
              }, _parent));
            });
            _push(`<!--]--></div><!--[-->`);
            ssrRenderList(item.children.filter((c) => c.children.length), (c) => {
              _push(`<div class="space-y-1"><p class="eyebrow mb-2">`);
              _push(ssrRenderComponent(_sfc_main$q, {
                href: c.url,
                class: "hover:underline"
              }, {
                default: withCtx((_, _push2, _parent2, _scopeId) => {
                  if (_push2) {
                    _push2(`${ssrInterpolate(c.label)}`);
                  } else {
                    return [
                      createTextVNode(toDisplayString(c.label), 1)
                    ];
                  }
                }),
                _: 2
              }, _parent));
              _push(`</p><!--[-->`);
              ssrRenderList(c.children, (g) => {
                _push(ssrRenderComponent(_sfc_main$q, {
                  key: g.label,
                  href: g.url,
                  "new-tab": g.newTab,
                  class: "block rounded-sm px-2 py-1.5 text-ink hover:bg-paper-deep"
                }, {
                  default: withCtx((_, _push2, _parent2, _scopeId) => {
                    if (_push2) {
                      _push2(`${ssrInterpolate(g.label)}`);
                    } else {
                      return [
                        createTextVNode(toDisplayString(g.label), 1)
                      ];
                    }
                  }),
                  _: 2
                }, _parent));
              });
              _push(`<!--]--></div>`);
            });
            _push(`<!--]--></div>`);
          } else {
            _push(`<ul><!--[-->`);
            ssrRenderList(item.children, (c) => {
              _push(`<li>`);
              _push(ssrRenderComponent(_sfc_main$q, {
                href: c.url,
                "new-tab": c.newTab,
                class: "block rounded-sm px-3 py-2 text-ink hover:bg-paper-deep"
              }, {
                default: withCtx((_, _push2, _parent2, _scopeId) => {
                  if (_push2) {
                    _push2(`${ssrInterpolate(c.label)}`);
                  } else {
                    return [
                      createTextVNode(toDisplayString(c.label), 1)
                    ];
                  }
                }),
                _: 2
              }, _parent));
              _push(`</li>`);
            });
            _push(`<!--]--></ul>`);
          }
          _push(`</div><!--]-->`);
        } else {
          _push(ssrRenderComponent(_sfc_main$q, {
            href: item.url,
            "new-tab": item.newTab,
            class: "flex h-full items-center whitespace-nowrap px-2.5 py-4 text-[0.92rem] font-medium text-ink hover:text-gold"
          }, {
            default: withCtx((_, _push2, _parent2, _scopeId) => {
              if (_push2) {
                _push2(`${ssrInterpolate(item.label)}`);
              } else {
                return [
                  createTextVNode(toDisplayString(item.label), 1)
                ];
              }
            }),
            _: 2
          }, _parent));
        }
        _push(`</li>`);
      });
      _push(`<!--]--></ul></nav>`);
    };
  }
});
const _sfc_setup$3 = _sfc_main$3.setup;
_sfc_main$3.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/MainNav.vue");
  return _sfc_setup$3 ? _sfc_setup$3(props, ctx) : void 0;
};
const _sfc_main$2 = /* @__PURE__ */ defineComponent({
  __name: "MobileNav",
  __ssrInlineRender: true,
  props: {
    items: {},
    quick: {}
  },
  setup(__props) {
    const open = ref(false);
    ref(null);
    ref(null);
    let off;
    onMounted(() => off = router.on("navigate", () => open.value = false));
    onBeforeUnmount(() => off?.());
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<div${ssrRenderAttrs(mergeProps({ class: "xl:hidden" }, _attrs))}><button type="button" class="btn btn-ghost px-3 py-2"${ssrRenderAttr("aria-expanded", open.value)} aria-controls="mobile-nav"><svg class="h-5 w-5" viewBox="0 0 20 20" aria-hidden="true"><path${ssrRenderAttr("d", open.value ? "M4 4l12 12M16 4L4 16" : "M3 6h14M3 10h14M3 14h14")} stroke="currentColor" stroke-width="1.8" fill="none"></path></svg><span class="sr-only">Menu</span></button><div id="mobile-nav" class="absolute inset-x-0 top-full z-50 max-h-[80vh] overflow-y-auto border-t border-rule bg-white shadow-xl" style="${ssrRenderStyle(open.value ? null : { display: "none" })}"><nav aria-label="Main (mobile)" class="container-hri py-4"><ul class="divide-y divide-rule"><!--[-->`);
      ssrRenderList(__props.items, (item) => {
        _push(`<li>`);
        if (item.children.length) {
          _push(`<details class="group"><summary class="flex cursor-pointer list-none items-center justify-between py-3 font-medium text-ink">${ssrInterpolate(item.label)}<span aria-hidden="true" class="text-gold group-open:rotate-45 transition-transform">+</span></summary><ul class="pb-3 pl-3"><!--[-->`);
          ssrRenderList(item.children, (c) => {
            _push(`<li>`);
            _push(ssrRenderComponent(_sfc_main$q, {
              href: c.url,
              "new-tab": c.newTab,
              class: "block py-2 text-ink-soft"
            }, {
              default: withCtx((_, _push2, _parent2, _scopeId) => {
                if (_push2) {
                  _push2(`${ssrInterpolate(c.label)}`);
                } else {
                  return [
                    createTextVNode(toDisplayString(c.label), 1)
                  ];
                }
              }),
              _: 2
            }, _parent));
            if (c.children.length) {
              _push(`<ul class="border-l border-rule pl-3"><!--[-->`);
              ssrRenderList(c.children, (g) => {
                _push(`<li>`);
                _push(ssrRenderComponent(_sfc_main$q, {
                  href: g.url,
                  class: "block py-1.5 text-sm text-ink-soft"
                }, {
                  default: withCtx((_, _push2, _parent2, _scopeId) => {
                    if (_push2) {
                      _push2(`${ssrInterpolate(g.label)}`);
                    } else {
                      return [
                        createTextVNode(toDisplayString(g.label), 1)
                      ];
                    }
                  }),
                  _: 2
                }, _parent));
                _push(`</li>`);
              });
              _push(`<!--]--></ul>`);
            } else {
              _push(`<!---->`);
            }
            _push(`</li>`);
          });
          _push(`<!--]--></ul></details>`);
        } else {
          _push(ssrRenderComponent(_sfc_main$q, {
            href: item.url,
            "new-tab": item.newTab,
            class: "block py-3 font-medium text-ink"
          }, {
            default: withCtx((_, _push2, _parent2, _scopeId) => {
              if (_push2) {
                _push2(`${ssrInterpolate(item.label)}`);
              } else {
                return [
                  createTextVNode(toDisplayString(item.label), 1)
                ];
              }
            }),
            _: 2
          }, _parent));
        }
        _push(`</li>`);
      });
      _push(`<!--]--></ul><p class="eyebrow mt-6 mb-2">Quick links</p><ul class="grid grid-cols-2 gap-x-4 gap-y-1 text-sm"><!--[-->`);
      ssrRenderList(__props.quick, (q) => {
        _push(`<li>`);
        _push(ssrRenderComponent(_sfc_main$q, {
          href: q.url,
          "new-tab": q.newTab,
          class: "block py-1 text-ink-soft"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(q.label)}`);
            } else {
              return [
                createTextVNode(toDisplayString(q.label), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</li>`);
      });
      _push(`<!--]--></ul></nav></div></div>`);
    };
  }
});
const _sfc_setup$2 = _sfc_main$2.setup;
_sfc_main$2.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Site/MobileNav.vue");
  return _sfc_setup$2 ? _sfc_setup$2(props, ctx) : void 0;
};
const _sfc_main$1 = /* @__PURE__ */ defineComponent({
  __name: "SiteLayout",
  __ssrInlineRender: true,
  setup(__props) {
    const page = usePage();
    const menus = computed(() => page.props.menus ?? { primary: [], footer: [], quick: [] });
    const q = ref("");
    const social = ["Facebook", "X (Twitter)", "LinkedIn", "YouTube"];
    const footerLinks = computed(() => menus.value.footer.filter((l) => !social.includes(l.label)));
    const socialLinks = computed(() => menus.value.footer.filter((l) => social.includes(l.label)));
    const year = (/* @__PURE__ */ new Date()).getFullYear();
    const compliance = computed(() => page.props.compliance ?? null);
    const fmtDate2 = (d) => new Date(d).toLocaleDateString("en-IN", { day: "numeric", month: "short", year: "numeric" });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), {
        title: unref(page).props.seo?.title
      }, null, _parent));
      _push(`<a href="#main" class="sr-only-focusable fixed left-3 top-3 z-[100] bg-gold-bright px-4 py-2 font-semibold text-indigo-900">Skip to main content</a><div data-topbar class="bg-indigo-900 text-[0.8rem] text-[#c8cfdd]"><div class="container-hri flex flex-wrap items-center justify-between gap-2 py-1.5"><p class="min-w-0">Government of India · Department of Atomic Energy</p><ul class="hidden flex-wrap items-center gap-x-4 md:flex"><!--[-->`);
      ssrRenderList(menus.value.quick.slice(0, 7), (l) => {
        _push(`<li>`);
        _push(ssrRenderComponent(_sfc_main$q, {
          href: l.url,
          "new-tab": l.newTab,
          class: "hover:text-white"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(l.label)}`);
            } else {
              return [
                createTextVNode(toDisplayString(l.label), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</li>`);
      });
      _push(`<!--]--><li><a href="/hi/" lang="hi" class="font-medium text-white hover:underline">हिन्दी</a></li></ul></div></div><header class="sticky top-0 z-30 border-b border-rule bg-paper/95 backdrop-blur supports-[backdrop-filter]:bg-paper/85"><div class="container-hri relative flex items-center justify-between gap-2 sm:gap-6">`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/",
        class: "min-w-0 flex-1 py-3 xl:flex-none",
        title: "Home"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(ssrRenderComponent(_sfc_main$4, null, null, _parent2, _scopeId));
          } else {
            return [
              createVNode(_sfc_main$4)
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`<div class="flex shrink-0 items-center gap-1 sm:gap-2">`);
      _push(ssrRenderComponent(_sfc_main$3, {
        items: menus.value.primary
      }, null, _parent));
      _push(`<form role="search" class="hidden 2xl:block"><label for="site-search" class="sr-only">Search the website</label><div class="flex items-center border border-rule bg-white focus-within:border-ink"><input id="site-search"${ssrRenderAttr("value", q.value)} type="search" placeholder="Search people, papers, talks…" class="w-56 bg-transparent px-3 py-2 text-sm outline-none" autocomplete="off"><button type="submit" class="px-3 text-ink-soft hover:text-ink" aria-label="Search"><svg class="h-4 w-4" viewBox="0 0 20 20" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5" fill="none" stroke="currentColor" stroke-width="1.8"></circle><path d="M13 13l4.5 4.5" stroke="currentColor" stroke-width="1.8"></path></svg></button></div></form>`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/search",
        class: "btn btn-ghost px-2.5 py-2 sm:px-3 2xl:hidden",
        "aria-label": "Search"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`<svg class="h-5 w-5" viewBox="0 0 20 20" aria-hidden="true"${_scopeId}><circle cx="8.5" cy="8.5" r="5.5" fill="none" stroke="currentColor" stroke-width="1.8"${_scopeId}></circle><path d="M13 13l4.5 4.5" stroke="currentColor" stroke-width="1.8"${_scopeId}></path></svg>`);
          } else {
            return [
              (openBlock(), createBlock("svg", {
                class: "h-5 w-5",
                viewBox: "0 0 20 20",
                "aria-hidden": "true"
              }, [
                createVNode("circle", {
                  cx: "8.5",
                  cy: "8.5",
                  r: "5.5",
                  fill: "none",
                  stroke: "currentColor",
                  "stroke-width": "1.8"
                }),
                createVNode("path", {
                  d: "M13 13l4.5 4.5",
                  stroke: "currentColor",
                  "stroke-width": "1.8"
                })
              ]))
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(ssrRenderComponent(_sfc_main$2, {
        items: menus.value.primary,
        quick: menus.value.quick
      }, null, _parent));
      _push(`</div></div></header><main id="main" tabindex="-1" class="outline-none">`);
      ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
      _push(`</main><footer class="mt-24 bg-ink text-[#c8cfdd]"><div class="container-hri grid gap-10 py-14 md:grid-cols-12 [&amp;&gt;*]:min-w-0"><div class="md:col-span-4">`);
      _push(ssrRenderComponent(_sfc_main$4, { inverse: "" }, null, _parent));
      _push(`<address class="mt-5 not-italic leading-relaxed [overflow-wrap:anywhere]">${ssrInterpolate(unref(page).props.site.contact.address)}<br> Tel: <a${ssrRenderAttr("href", `tel:${unref(page).props.site.contact.phone.replace(/[^+\d]/g, "")}`)} class="text-white hover:underline">${ssrInterpolate(unref(page).props.site.contact.phone)}</a></address><p class="mt-4 text-sm">An autonomous institute aided by the Department of Atomic Energy, Government of India.</p></div><nav aria-label="Footer" class="md:col-span-5"><h2 class="eyebrow !text-gold-bright mb-4">Information</h2><ul class="grid grid-cols-1 gap-x-6 gap-y-2 text-sm min-[400px]:grid-cols-2 [&amp;&gt;li]:min-w-0 [overflow-wrap:anywhere]"><!--[-->`);
      ssrRenderList(footerLinks.value, (l) => {
        _push(`<li>`);
        _push(ssrRenderComponent(_sfc_main$q, {
          href: l.url,
          "new-tab": l.newTab,
          class: "hover:text-white hover:underline"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(l.label)}`);
            } else {
              return [
                createTextVNode(toDisplayString(l.label), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</li>`);
      });
      _push(`<!--]--></ul></nav><div class="md:col-span-3"><h2 class="eyebrow !text-gold-bright mb-4">Follow HRI</h2><ul class="space-y-2 text-sm"><!--[-->`);
      ssrRenderList(socialLinks.value, (l) => {
        _push(`<li>`);
        _push(ssrRenderComponent(_sfc_main$q, {
          href: l.url,
          "new-tab": "",
          class: "hover:text-white hover:underline"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(l.label)}`);
            } else {
              return [
                createTextVNode(toDisplayString(l.label), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</li>`);
      });
      _push(`<!--]--></ul></div></div>`);
      if (compliance.value && Object.keys(compliance.value).length) {
        _push(`<section class="border-t border-white/10" aria-labelledby="ft-compliance"><div class="container-hri py-8"><h2 id="ft-compliance" class="eyebrow !text-gold-bright">Standards &amp; Compliance</h2><div class="mt-4 grid gap-6 text-sm sm:grid-cols-2 lg:grid-cols-4 [&amp;&gt;*]:min-w-0 [overflow-wrap:anywhere]">`);
        if (compliance.value.certified?.length) {
          _push(`<div><h3 class="font-semibold text-white">Certified by</h3><ul class="mt-2 space-y-3"><!--[-->`);
          ssrRenderList(compliance.value.certified, (c) => {
            _push(`<li class="flex gap-3">`);
            if (c.badge) {
              _push(ssrRenderComponent(_sfc_main$r, {
                media: c.badge,
                "img-class": "h-10 w-auto shrink-0 rounded-sm bg-white p-0.5",
                sizes: "40px"
              }, null, _parent));
            } else {
              _push(`<!---->`);
            }
            _push(`<span class="min-w-0"><span class="text-white">${ssrInterpolate(c.short_name)}</span><br>${ssrInterpolate(c.certifying_body)}`);
            if (c.certificate_reference) {
              _push(`<!--[--> · Ref. ${ssrInterpolate(c.certificate_reference)}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            if (c.expires_on) {
              _push(`<!--[--><br>Valid until ${ssrInterpolate(fmtDate2(c.expires_on))}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            _push(`</span></li>`);
          });
          _push(`<!--]--></ul></div>`);
        } else {
          _push(`<!---->`);
        }
        if (compliance.value.assessed?.length) {
          _push(`<div><h3 class="font-semibold text-white">Assessed against</h3><ul class="mt-2 space-y-3"><!--[-->`);
          ssrRenderList(compliance.value.assessed, (c) => {
            _push(`<li class="flex gap-3">`);
            if (c.badge) {
              _push(ssrRenderComponent(_sfc_main$r, {
                media: c.badge,
                "img-class": "h-10 w-auto shrink-0 rounded-sm bg-white p-0.5",
                sizes: "40px"
              }, null, _parent));
            } else {
              _push(`<!---->`);
            }
            _push(`<span class="min-w-0"><span class="text-white">${ssrInterpolate(c.short_name)}</span><br>by ${ssrInterpolate(c.certifying_body)}`);
            if (c.certificate_reference) {
              _push(`<!--[--> · Ref. ${ssrInterpolate(c.certificate_reference)}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            if (c.expires_on) {
              _push(`<!--[--><br>Valid until ${ssrInterpolate(fmtDate2(c.expires_on))}<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            _push(`</span></li>`);
          });
          _push(`<!--]--></ul></div>`);
        } else {
          _push(`<!---->`);
        }
        if (compliance.value.compliant?.length) {
          _push(`<div><h3 class="font-semibold text-white">Compliant with</h3><ul class="mt-2 space-y-1"><!--[-->`);
          ssrRenderList(compliance.value.compliant, (c) => {
            _push(`<li>${ssrInterpolate(c.short_name)}</li>`);
          });
          _push(`<!--]--></ul></div>`);
        } else {
          _push(`<!---->`);
        }
        if (compliance.value.in_progress?.length) {
          _push(`<div><h3 class="font-semibold text-white">Assessment in progress</h3><ul class="mt-2 space-y-1"><!--[-->`);
          ssrRenderList(compliance.value.in_progress, (c) => {
            _push(`<li>${ssrInterpolate(c.short_name)}`);
            if (c.certifying_body) {
              _push(`<!--[--> (${ssrInterpolate(c.certifying_body)})<!--]-->`);
            } else {
              _push(`<!---->`);
            }
            _push(`</li>`);
          });
          _push(`<!--]--></ul></div>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div><p class="mt-4 text-xs">“Compliant with” is HRI&#39;s own verified declaration; “Certified” and “Assessed” are issued by independent bodies. `);
        _push(ssrRenderComponent(unref(Link), {
          href: "/website-compliance/",
          class: "text-white underline"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`Details of each standard`);
            } else {
              return [
                createTextVNode("Details of each standard")
              ];
            }
          }),
          _: 1
        }, _parent));
        _push(`</p></div></section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<div class="border-t border-white/10"><div class="container-hri flex flex-col gap-2 py-5 text-xs sm:flex-row sm:justify-between sm:gap-6 [overflow-wrap:anywhere]"><p>© ${ssrInterpolate(unref(year))} Harish-Chandra Research Institute. Content owned and maintained by HRI.</p><p class="flex flex-wrap gap-x-1">`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/sitemap/",
        class: "hover:text-white"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Sitemap`);
          } else {
            return [
              createTextVNode("Sitemap")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(` · `);
      _push(ssrRenderComponent(unref(Link), {
        href: "/web-info/",
        class: "hover:text-white"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Accessibility &amp; website policies`);
          } else {
            return [
              createTextVNode("Accessibility & website policies")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(` · `);
      _push(ssrRenderComponent(unref(Link), {
        href: "/website-compliance/",
        class: "hover:text-white"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Standards &amp; compliance`);
          } else {
            return [
              createTextVNode("Standards & compliance")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</p></div></div></footer><!--]-->`);
    };
  }
});
const _sfc_setup$1 = _sfc_main$1.setup;
_sfc_main$1.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Layouts/SiteLayout.vue");
  return _sfc_setup$1 ? _sfc_setup$1(props, ctx) : void 0;
};
const _sfc_main = /* @__PURE__ */ defineComponent({
  __name: "AdminLayout",
  __ssrInlineRender: true,
  setup(__props) {
    const page = usePage();
    const admin = computed(() => page.props.admin);
    const current = (url) => url === admin.value.prefix ? page.url === url : page.url.startsWith(url);
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), null, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`<meta name="robots" content="noindex, nofollow"${_scopeId}>`);
          } else {
            return [
              createVNode("meta", {
                name: "robots",
                content: "noindex, nofollow"
              })
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`<a href="#admin-main" class="sr-only-focusable fixed left-3 top-3 z-[100] bg-gold-bright px-4 py-2 font-semibold text-indigo-900">Skip to content</a><div class="flex min-h-screen bg-[#f4f2ec]"><aside class="hidden w-64 shrink-0 bg-ink text-[#c8cfdd] md:block"><div class="border-b border-white/10 p-5"><p class="font-serif text-lg text-white">HRI Admin Portal</p><p class="text-xs">Restricted · all actions are audited</p></div><nav aria-label="Administration" class="p-3"><ul class="space-y-0.5 text-sm"><!--[-->`);
      ssrRenderList(admin.value.nav, (n) => {
        _push(`<li>`);
        _push(ssrRenderComponent(unref(Link), {
          href: n.url,
          "aria-current": current(n.url) ? "page" : void 0,
          class: ["block rounded-sm px-3 py-2", current(n.url) ? "bg-white/10 font-semibold text-white" : "hover:bg-white/5 hover:text-white"]
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(n.label)}`);
            } else {
              return [
                createTextVNode(toDisplayString(n.label), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
        _push(`</li>`);
      });
      _push(`<!--]--></ul></nav></aside><div class="flex min-w-0 grow flex-col"><header class="flex items-center justify-between gap-4 border-b border-rule bg-white px-6 py-3"><details class="md:hidden"><summary class="btn btn-ghost px-3 py-1.5">Menu</summary><nav aria-label="Administration (mobile)" class="absolute left-0 right-0 z-50 mt-2 bg-ink p-3 text-white"><!--[-->`);
      ssrRenderList(admin.value.nav, (n) => {
        _push(ssrRenderComponent(unref(Link), {
          key: n.url,
          href: n.url,
          class: "block px-3 py-2"
        }, {
          default: withCtx((_, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`${ssrInterpolate(n.label)}`);
            } else {
              return [
                createTextVNode(toDisplayString(n.label), 1)
              ];
            }
          }),
          _: 2
        }, _parent));
      });
      _push(`<!--]--></nav></details><p class="text-sm text-ink-muted">Signed in as <span class="font-medium text-ink">${ssrInterpolate(admin.value.user.name)}</span> · ${ssrInterpolate(admin.value.user.roles.join(", "))}</p><div class="flex items-center gap-3"><a href="/" target="_blank" class="text-sm text-ink-soft underline">View site</a>`);
      _push(ssrRenderComponent(unref(Link), {
        href: `${admin.value.prefix}/account`,
        class: "text-sm text-ink-soft underline"
      }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`My account`);
          } else {
            return [
              createTextVNode("My account")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`<button type="button" class="btn btn-ghost px-3 py-1.5 text-sm">Sign out</button></div></header>`);
      if (unref(page).props.flash.success || unref(page).props.flash.error || unref(page).props.flash.status) {
        _push(`<div class="px-6 pt-4" role="status" aria-live="polite">`);
        if (unref(page).props.flash.success) {
          _push(`<p class="border-l-4 border-success bg-[#edf5ee] px-4 py-3 text-sm">${ssrInterpolate(unref(page).props.flash.success)}</p>`);
        } else {
          _push(`<!---->`);
        }
        if (unref(page).props.flash.error) {
          _push(`<p class="border-l-4 border-alert bg-[#fbeeec] px-4 py-3 text-sm">${ssrInterpolate(unref(page).props.flash.error)}</p>`);
        } else {
          _push(`<!---->`);
        }
        if (unref(page).props.flash.status) {
          _push(`<p class="border-l-4 border-gold bg-paper-deep px-4 py-3 text-sm">${ssrInterpolate(unref(page).props.flash.status)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<main id="admin-main" tabindex="-1" class="min-w-0 grow p-6 outline-none">`);
      ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
      _push(`</main></div></div><!--]-->`);
    };
  }
});
const _sfc_setup = _sfc_main.setup;
_sfc_main.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Layouts/AdminLayout.vue");
  return _sfc_setup ? _sfc_setup(props, ctx) : void 0;
};
createServer(
  (page) => createInertiaApp({
    page,
    render: renderToString,
    title: (title) => title,
    resolve: (name) => {
      const pages = /* @__PURE__ */ Object.assign({ "./Pages/Admin/Account.vue": __vite_glob_0_0, "./Pages/Admin/Auth/Login.vue": __vite_glob_0_1, "./Pages/Admin/Auth/RecoveryCodes.vue": __vite_glob_0_2, "./Pages/Admin/Auth/TwoFactorChallenge.vue": __vite_glob_0_3, "./Pages/Admin/Auth/TwoFactorSetup.vue": __vite_glob_0_4, "./Pages/Admin/Branding.vue": __vite_glob_0_5, "./Pages/Admin/Compliance/Checks.vue": __vite_glob_0_6, "./Pages/Admin/Compliance/Edit.vue": __vite_glob_0_7, "./Pages/Admin/Compliance/Evidence.vue": __vite_glob_0_8, "./Pages/Admin/Compliance/Index.vue": __vite_glob_0_9, "./Pages/Admin/Dashboard.vue": __vite_glob_0_10, "./Pages/Admin/Documents.vue": __vite_glob_0_11, "./Pages/Admin/Media/Index.vue": __vite_glob_0_12, "./Pages/Admin/Media/Show.vue": __vite_glob_0_13, "./Pages/Admin/Menus.vue": __vite_glob_0_14, "./Pages/Admin/Resource/Form.vue": __vite_glob_0_15, "./Pages/Admin/Resource/Index.vue": __vite_glob_0_16, "./Pages/Admin/Security/Audit.vue": __vite_glob_0_17, "./Pages/Admin/Security/Index.vue": __vite_glob_0_18, "./Pages/Admin/Users/Index.vue": __vite_glob_0_19, "./Pages/Error.vue": __vite_glob_0_20, "./Pages/Site/Compliance.vue": __vite_glob_0_21, "./Pages/Site/Directory.vue": __vite_glob_0_22, "./Pages/Site/Gallery/Index.vue": __vite_glob_0_23, "./Pages/Site/Gallery/Show.vue": __vite_glob_0_24, "./Pages/Site/Home.vue": __vite_glob_0_25, "./Pages/Site/Meetings.vue": __vite_glob_0_26, "./Pages/Site/News/Index.vue": __vite_glob_0_27, "./Pages/Site/News/Show.vue": __vite_glob_0_28, "./Pages/Site/Page.vue": __vite_glob_0_29, "./Pages/Site/People/Alumni.vue": __vite_glob_0_30, "./Pages/Site/People/Discipline.vue": __vite_glob_0_31, "./Pages/Site/People/Index.vue": __vite_glob_0_32, "./Pages/Site/People/Show.vue": __vite_glob_0_33, "./Pages/Site/Publications.vue": __vite_glob_0_34, "./Pages/Site/Search.vue": __vite_glob_0_35, "./Pages/Site/Sitemap.vue": __vite_glob_0_36, "./Pages/Site/Talks.vue": __vite_glob_0_37, "./Pages/Site/Tenders.vue": __vite_glob_0_38 });
      const p = pages[`./Pages/${name}.vue`].default;
      p.layout = p.layout !== void 0 ? p.layout : name.startsWith("Admin/Auth/") ? null : name.startsWith("Admin/") ? _sfc_main : _sfc_main$1;
      return p;
    },
    setup({ App, props, plugin }) {
      return createSSRApp({ render: () => h(App, props) }).use(plugin);
    }
  })
);
