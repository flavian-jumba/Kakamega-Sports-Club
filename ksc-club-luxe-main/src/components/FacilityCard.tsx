import { ArrowRight } from "lucide-react";
import { Button } from "@/components/ui/button";

interface FacilityCardProps {
  title: string;
  description: string;
  image: string;
  features?: string[];
}

const FacilityCard = ({ title, description, image, features }: FacilityCardProps) => {
  return (
    <div className="group relative overflow-hidden rounded-3xl bg-white shadow-lg hover:shadow-2xl smooth-transition luxury-hover">
      {/* Image */}
      <div className="relative h-80 overflow-hidden">
        <img
          src={image}
          alt={title}
          className="w-full h-full object-cover smooth-transition group-hover:scale-110"
        />
        <div className="absolute inset-0 bg-gradient-to-t from-charcoal/80 via-charcoal/20 to-transparent" />
      </div>

      {/* Content */}
      <div className="p-8 space-y-4">
        <h3 className="text-3xl font-serif font-bold text-forest-green">
          {title}
        </h3>
        <p className="text-muted-foreground leading-relaxed">
          {description}
        </p>

        {features && features.length > 0 && (
          <ul className="space-y-2 pt-2">
            {features.map((feature, index) => (
              <li key={index} className="flex items-center gap-2 text-sm text-foreground/70">
                <div className="w-1.5 h-1.5 rounded-full bg-gold" />
                {feature}
              </li>
            ))}
          </ul>
        )}

        <Button
          variant="ghost"
          className="text-forest-green hover:text-gold hover:bg-transparent p-0 mt-4 group/btn"
        >
          Learn More
          <ArrowRight className="ml-2 group-hover/btn:translate-x-1 smooth-transition" size={16} />
        </Button>
      </div>

      {/* Decorative Gold Line */}
      <div className="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-gold to-transparent opacity-0 group-hover:opacity-100 smooth-transition" />
    </div>
  );
};

export default FacilityCard;
