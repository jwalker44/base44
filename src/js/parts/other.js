export function other() {
  console.log("other");
  const mediaQuery = window.matchMedia("(min-width: 767px)");
  let tA = "play reverse play reverse";
  if (!mediaQuery.matches) {
    tA = "play none none none";
  }
  const other = gsap
    .timeline({
      scrollTrigger: {
        trigger: "#landing-other",
        start: "top 50%", // when top of the element hits 20% of viewport
        toggleActions: "play reverse play reverse", // Customize as needed
      },
    })
    .to(".other-text", {
      y: "0px",
      opacity: "1",
      ease: "power4.out",
      filter: "blur(0px)",
      duration: 1,
    })
    .to(".other-panel", {
      y: "0px",
      opacity: "1",
      ease: "power4.out",
      filter: "blur(0px)",
      duration: 1,
      stagger: 0.5,
    });

  const other2 = gsap
    .timeline({
      scrollTrigger: {
        trigger: "#landing-other",
        start: "top 50%", // when top of the element hits 20% of viewport
        toggleActions: tA, // Customize as needed
      },
    })
    .to(
      ".other-background",
      {
        y: "0px",
        opacity: "1",
        ease: "power4.out",
        filter: "blur(2px)",
        duration: 1,
        stagger: 0.5,
      },
      1.5,
    )
    .to(
      ".other-icon",
      {
        y: "0px",
        opacity: "1",
        ease: "power4.out",
        duration: 1,
        stagger: 0.5,
      },
      1.5,
    );
}
