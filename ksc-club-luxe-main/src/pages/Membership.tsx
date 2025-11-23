import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import { Button } from "@/components/ui/button";
import { Check, Crown, Star, Sparkles } from "lucide-react";

const Membership = () => {
  const tiers = [
    {
      name: "Social",
      icon: Star,
      price: "KSh 50,000",
      period: "per year",
      description: "Perfect for those who want to enjoy our social amenities and dining.",
      features: [
        "Clubhouse access",
        "Restaurant & bar privileges",
        "Event attendance",
        "Guest privileges (2 per month)",
        "Social activities access",
      ],
    },
    {
      name: "Sport",
      icon: Sparkles,
      price: "KSh 120,000",
      period: "per year",
      description:
        "Full access to all sporting facilities with priority booking advantages.",
      features: [
        "All Social benefits",
        "Unlimited golf course access",
        "Tennis court access",
        "Swimming pool access",
        "Fitness center access",
        "10% discount on coaching",
        "Priority event registration",
      ],
      popular: true,
    },
    {
      name: "Premium",
      icon: Crown,
      price: "KSh 250,000",
      period: "per year",
      description: "Ultimate membership with exclusive perks and VIP treatment.",
      features: [
        "All Sport benefits",
        "Unlimited guest privileges",
        "Private locker room",
        "Complimentary coaching sessions (4/year)",
        "VIP event access",
        "20% discount on all services",
        "Dedicated concierge service",
        "Tournament entry privileges",
      ],
    },
  ];

  const benefits = [
    {
      title: "World-Class Facilities",
      description:
        "Access championship golf, premium tennis courts, Olympic pool, and modern fitness center.",
    },
    {
      title: "Exclusive Events",
      description:
        "Member-only tournaments, social gatherings, and networking opportunities.",
    },
    {
      title: "Expert Coaching",
      description:
        "Professional instruction available across all sports with certified trainers.",
    },
    {
      title: "Fine Dining",
      description:
        "Exquisite culinary experiences with member-exclusive menus and events.",
    },
  ];

  return (
    <div className="min-h-screen">
      <Navbar />

      {/* Hero Section */}
      <section className="pt-32 pb-20 bg-gradient-to-b from-muted/30 to-white">
        <div className="container mx-auto px-6">
          <div className="text-center max-w-3xl mx-auto space-y-6">
            <span className="text-gold font-medium tracking-widest uppercase text-sm">
              Join Our Community
            </span>
            <h1 className="text-5xl md:text-6xl font-serif font-bold text-forest-green">
              Membership Plans
            </h1>
            <p className="text-xl text-muted-foreground leading-relaxed">
              Choose the membership that fits your lifestyle and enjoy exclusive access
              to Kenya's premier sports and leisure destination.
            </p>
          </div>
        </div>
      </section>

      {/* Membership Tiers */}
      <section className="py-16 bg-white">
        <div className="container mx-auto px-6">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-7xl mx-auto">
            {tiers.map((tier, index) => (
              <div
                key={index}
                className={`rounded-3xl p-8 space-y-6 smooth-transition relative ${
                  tier.popular
                    ? "bg-gradient-to-br from-forest-green to-forest-green-light text-white shadow-2xl scale-105 border-4 border-gold"
                    : "bg-white shadow-lg hover:shadow-xl border border-border"
                }`}
              >
                {tier.popular && (
                  <div className="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span className="bg-gold text-charcoal px-6 py-2 rounded-full text-sm font-bold shadow-lg">
                      Most Popular
                    </span>
                  </div>
                )}

                <div className="text-center space-y-4">
                  <div
                    className={`w-16 h-16 mx-auto rounded-full flex items-center justify-center ${
                      tier.popular
                        ? "bg-gold/20"
                        : "bg-gradient-to-br from-forest-green to-forest-green-light"
                    }`}
                  >
                    <tier.icon
                      className={tier.popular ? "text-gold" : "text-white"}
                      size={32}
                    />
                  </div>

                  <div>
                    <h3
                      className={`text-3xl font-serif font-bold ${
                        tier.popular ? "text-white" : "text-forest-green"
                      }`}
                    >
                      {tier.name}
                    </h3>
                    <p
                      className={`text-sm mt-2 ${
                        tier.popular ? "text-white/80" : "text-muted-foreground"
                      }`}
                    >
                      {tier.description}
                    </p>
                  </div>

                  <div className="py-4">
                    <div
                      className={`text-5xl font-bold ${
                        tier.popular ? "text-white" : "text-forest-green"
                      }`}
                    >
                      {tier.price}
                    </div>
                    <div
                      className={`text-sm ${
                        tier.popular ? "text-white/70" : "text-muted-foreground"
                      }`}
                    >
                      {tier.period}
                    </div>
                  </div>
                </div>

                <ul className="space-y-3">
                  {tier.features.map((feature, i) => (
                    <li key={i} className="flex items-start gap-3">
                      <Check
                        className={`flex-shrink-0 mt-0.5 ${
                          tier.popular ? "text-gold" : "text-forest-green"
                        }`}
                        size={18}
                      />
                      <span
                        className={`text-sm ${
                          tier.popular ? "text-white/90" : "text-foreground"
                        }`}
                      >
                        {feature}
                      </span>
                    </li>
                  ))}
                </ul>

                <Button
                  className={`w-full rounded-full py-6 font-semibold text-lg ${
                    tier.popular
                      ? "bg-gold hover:bg-gold-light text-charcoal"
                      : "bg-forest-green hover:bg-forest-green-light text-white"
                  }`}
                >
                  Choose {tier.name}
                </Button>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Benefits Grid */}
      <section className="py-20 bg-gradient-to-b from-muted/30 to-white">
        <div className="container mx-auto px-6">
          <div className="text-center max-w-2xl mx-auto mb-12">
            <h2 className="text-4xl font-serif font-bold text-forest-green mb-4">
              Membership Benefits
            </h2>
            <p className="text-muted-foreground">
              Experience the privileges that come with being part of Kenya's most
              prestigious sports club.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            {benefits.map((benefit, index) => (
              <div
                key={index}
                className="p-8 rounded-2xl bg-white shadow-lg hover:shadow-xl smooth-transition"
              >
                <h3 className="text-2xl font-serif font-bold text-forest-green mb-3">
                  {benefit.title}
                </h3>
                <p className="text-muted-foreground leading-relaxed">
                  {benefit.description}
                </p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Application CTA */}
      <section className="py-20 bg-gradient-to-br from-forest-green to-forest-green-light">
        <div className="container mx-auto px-6 text-center">
          <div className="max-w-2xl mx-auto space-y-6">
            <Crown className="w-16 h-16 mx-auto text-gold" />
            <h2 className="text-4xl font-serif font-bold text-white">
              Ready to Join the Club?
            </h2>
            <p className="text-xl text-white/90 leading-relaxed">
              Begin your membership application today and become part of an exclusive
              community dedicated to excellence in sport and leisure.
            </p>
            <div className="flex flex-col sm:flex-row gap-4 justify-center pt-4">
              <Button
                size="lg"
                className="bg-gold hover:bg-gold-light text-charcoal font-semibold px-8 py-4 rounded-full text-lg shadow-lg hover:scale-105 smooth-transition"
              >
                Apply for Membership
              </Button>
              <Button
                size="lg"
                variant="outline"
                className="border-2 border-white text-white hover:bg-white/10 backdrop-blur-sm px-8 py-4 rounded-full text-lg font-semibold smooth-transition"
              >
                Schedule Tour
              </Button>
            </div>
          </div>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default Membership;
